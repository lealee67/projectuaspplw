<?php

namespace App\Http\Controllers;

use App\Models\JadwalPertandingan;
use App\Models\Pendaftaran;
use App\Models\Turnamen;
use App\Services\BracketService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * T3 - Jadwal Pertandingan (bracket single elimination)
 */
class JadwalPertandinganController extends Controller
{
    public function __construct(private BracketService $bracket)
    {
    }

    /** Pilih turnamen, lalu lihat bracket dan jadwalnya */
    public function index(Request $request): View
    {
        $turnamenId = $request->integer('turnamen_id');
        $turnamen = $turnamenId
            ? Turnamen::with('kategoriKompetisi.game')->find($turnamenId)
            : null;

        return view('jadwal-pertandingan.index', [
            'daftarTurnamen' => Turnamen::orderByDesc('id')->get(['id', 'nama_turnamen']),
            'turnamen'       => $turnamen,
            'rounds'         => $turnamen ? $this->bracket->rondePerTurnamen($turnamen->id) : collect(),
            'jumlahDiterima' => $turnamen
                ? Pendaftaran::where('turnamen_id', $turnamen->id)
                    ->where('status', BracketService::STATUS_TERDAFTAR)
                    ->where(function ($query) use ($turnamen) {
                        $query->whereHas('turnamen', function ($q) {
                            $q->where('biaya_pendaftaran', '<=', 0);
                        })->orWhereHas('pembayaran', function ($q) {
                            $q->where('status', 'lunas');
                        });
                    })
                    ->count()
                : 0,
        ]);
    }

    /** Susun bracket otomatis */
    public function generate(Turnamen $turnamen): RedirectResponse
    {
        try {
            $jumlah = $this->bracket->generate($turnamen, Auth::id());
        } catch (DomainException $e) {
            return redirect()->route('jadwal-pertandingan.index', ['turnamen_id' => $turnamen->id])
                ->with('error', $e->getMessage());
        }

        return redirect()->route('jadwal-pertandingan.index', ['turnamen_id' => $turnamen->id])
            ->with('success', "Bracket berhasil disusun ($jumlah pertandingan). Atur tanggal, jam, dan lokasi tiap pertandingan lewat tombol Edit.");
    }

    /** Hapus semua jadwal turnamen (selama belum ada hasil) */
    public function reset(Turnamen $turnamen): RedirectResponse
    {
        try {
            $this->bracket->reset($turnamen);
        } catch (DomainException $e) {
            return redirect()->route('jadwal-pertandingan.index', ['turnamen_id' => $turnamen->id])
                ->with('error', $e->getMessage());
        }

        return redirect()->route('jadwal-pertandingan.index', ['turnamen_id' => $turnamen->id])
            ->with('success', 'Jadwal berhasil direset.');
    }

    public function edit($id)
    {
        $jadwal = $this->bracket->detail((int) $id);
        abort_if(! $jadwal, 404);

        if ($jadwal->hasil_id) {
            return redirect()->route('jadwal-pertandingan.index', ['turnamen_id' => $jadwal->turnamen_id])
                ->with('error', 'Pertandingan yang sudah memiliki hasil tidak dapat diubah jadwalnya.');
        }

        return view('jadwal-pertandingan.edit', [
            'jadwal'   => $jadwal,
            'turnamen' => Turnamen::findOrFail($jadwal->turnamen_id),
        ]);
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $jadwal = JadwalPertandingan::with('turnamen')->findOrFail($id);
        $turnamen = $jadwal->turnamen;

        if ($jadwal->status === BracketService::STATUS_SELESAI) {
            return redirect()->route('jadwal-pertandingan.index', ['turnamen_id' => $turnamen->id])
                ->with('error', 'Pertandingan yang sudah selesai tidak dapat diubah jadwalnya.');
        }

        $data = $request->validate([
            'tanggal_pertandingan' => [
                'required', 'date',
                'after_or_equal:' . $turnamen->tanggal_mulai->toDateString(),
                'before_or_equal:' . $turnamen->tanggal_selesai->toDateString(),
            ],
            'jam_pertandingan'  => ['required', 'date_format:H:i'],
            'mode_pelaksanaan'  => ['required', Rule::in(['online', 'offline'])],
            'lokasi'            => ['nullable', 'string', 'max:255', 'required_if:mode_pelaksanaan,offline'],
            'link_pertandingan' => ['nullable', 'url', 'max:255'],
        ], [
            'required'                       => ':attribute wajib diisi.',
            'tanggal_pertandingan.after_or_equal'  => 'Tanggal pertandingan tidak boleh sebelum tanggal mulai turnamen (' . $turnamen->tanggal_mulai->format('d/m/Y') . ').',
            'tanggal_pertandingan.before_or_equal' => 'Tanggal pertandingan tidak boleh setelah tanggal selesai turnamen (' . $turnamen->tanggal_selesai->format('d/m/Y') . ').',
            'jam_pertandingan.date_format'   => 'Format jam harus JJ:MM.',
            'lokasi.required_if'             => 'Lokasi wajib diisi untuk pertandingan offline.',
            'url'                            => 'Link pertandingan harus berupa URL yang valid (diawali http:// atau https://).',
        ], [
            'tanggal_pertandingan' => 'Tanggal pertandingan',
            'jam_pertandingan'     => 'Jam pertandingan',
            'mode_pelaksanaan'     => 'Mode pelaksanaan',
        ]);

        // Online: tidak butuh lokasi. Offline: tidak butuh link.
        if ($data['mode_pelaksanaan'] === 'online') {
            $data['lokasi'] = null;
        } else {
            $data['link_pertandingan'] = null;
        }

        $jadwal->update($data);

        return redirect()->route('jadwal-pertandingan.index', ['turnamen_id' => $turnamen->id])
            ->with('success', 'Jadwal pertandingan berhasil diperbarui.');
    }

    public function pesertaIndex(Request $request)
    {
        $tournaments = Turnamen::with('kategoriKompetisi.game')
            ->orderByDesc('id')
            ->get();

        $query = JadwalPertandingan::with([
            'turnamen.kategoriKompetisi.game',
            // Jika ada relasi tim/peserta (misal: 'timA', 'timB' atau 'peserta1', 'peserta2'),
            // bisa ditambahkan di sini setelah mengecek nama relasinya di model JadwalPertandingan.
        ]);

        if ($request->filled('turnamen_id')) {
            $query->where('turnamen_id', $request->turnamen_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('turnamen', function ($tq) use ($search) {
                    $tq->where('nama_turnamen', 'like', "%{$search}%");
                });
            });
        }

        $schedules = $query->latest()->paginate(10)->withQueryString();

        return view('peserta.jadwal.index', compact('schedules', 'tournaments'));
    }

    public function guestIndex(Request $request)
    {
         $schedules = JadwalPertandingan::with([
        'turnamen.kategoriKompetisi.game',
        ])
            ->latest()
            ->paginate(10);

    return view('guest.jadwal-pertandingan', compact('schedules'));
    }
}
