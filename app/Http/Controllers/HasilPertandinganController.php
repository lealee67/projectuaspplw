<?php

namespace App\Http\Controllers;

use App\Models\Turnamen;
use App\Models\HasilPertandingan;
use App\Models\JadwalPertandingan;
use App\Models\Turnamen;
use App\Services\BracketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * T4 - Hasil Pertandingan
 * Pemenang ditentukan otomatis dari skor tertinggi, status jadwal menjadi selesai,
 * dan pemenang diteruskan ke slot pertandingan babak berikutnya.
 */
class HasilPertandinganController extends Controller
{
    public function __construct(private BracketService $bracket)
    {
    }

    /** Pilih turnamen, lihat pertandingan yang siap diisi hasilnya */
    public function index(Request $request): View
    {
        $turnamenId = $request->integer('turnamen_id');
        $turnamen = $turnamenId
            ? Turnamen::with('kategoriKompetisi.game')->find($turnamenId)
            : null;

        return view('hasil-pertandingan.index', [
            'daftarTurnamen' => Turnamen::orderByDesc('id')->get(['id', 'nama_turnamen']),
            'turnamen'       => $turnamen,
            'rounds'         => $turnamen ? $this->bracket->rondePerTurnamen($turnamen->id) : collect(),
        ]);
    }

    /** Form input skor untuk satu pertandingan */
    public function create(Request $request)
    {
        $jadwal = $this->bracket->detail((int) $request->query('jadwal_id'));

        if (! $jadwal) {
            return redirect()->route('hasil-pertandingan.index')
                ->with('error', 'Pertandingan tidak ditemukan.');
        }

        $kembali = ['turnamen_id' => $jadwal->turnamen_id];

        if ($jadwal->hasil_id) {
            return redirect()->route('hasil-pertandingan.index', $kembali)
                ->with('error', 'Pertandingan ini sudah memiliki hasil.');
        }

        if (! $jadwal->peserta_1_id || ! $jadwal->peserta_2_id) {
            return redirect()->route('hasil-pertandingan.index', $kembali)
                ->with('error', 'Hasil belum dapat diisi karena peserta pertandingan belum lengkap (menunggu babak sebelumnya).');
        }

        return view('hasil-pertandingan.create', [
            'jadwal'   => $jadwal,
            'turnamen' => Turnamen::findOrFail($jadwal->turnamen_id),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jadwal_pertandingan_id' => ['required', 'exists:jadwal_pertandingan,id'],
            'skor_peserta_1'         => ['required', 'integer', 'min:0', 'max:999'],
            'skor_peserta_2'         => ['required', 'integer', 'min:0', 'max:999', 'different:skor_peserta_1'],
        ], [
            'required'                  => ':attribute wajib diisi.',
            'integer'                   => ':attribute harus berupa bilangan bulat.',
            'min'                       => ':attribute tidak boleh negatif.',
            'max'                       => ':attribute terlalu besar.',
            'skor_peserta_2.different'  => 'Skor tidak boleh seri. Pertandingan single elimination harus ada pemenang.',
        ], [
            'skor_peserta_1' => 'Skor peserta 1',
            'skor_peserta_2' => 'Skor peserta 2',
        ]);

        $turnamenId = JadwalPertandingan::findOrFail($data['jadwal_pertandingan_id'])->turnamen_id;
        $kembali = ['turnamen_id' => $turnamenId];

        $hasil = DB::transaction(function () use ($data) {
            // Kunci baris agar dua panitia tidak menginput hasil yang sama bersamaan
            $j = JadwalPertandingan::lockForUpdate()->findOrFail($data['jadwal_pertandingan_id']);

            if ($j->status === BracketService::STATUS_SELESAI
                || HasilPertandingan::where('jadwal_pertandingan_id', $j->id)->exists()) {
                return 'sudah';
            }

            if (! $j->peserta_1_id || ! $j->peserta_2_id) {
                return 'belum_lengkap';
            }

            // Pemenang = skor tertinggi, otomatis salah satu dari dua peserta (aturan bisnis no. 6)
            $pemenang = $data['skor_peserta_1'] > $data['skor_peserta_2']
                ? $j->peserta_1_id
                : $j->peserta_2_id;

            HasilPertandingan::create([
                'jadwal_pertandingan_id'  => $j->id,
                'turnamen_id'             => $j->turnamen_id,
                'skor_peserta_1'          => $data['skor_peserta_1'],
                'skor_peserta_2'          => $data['skor_peserta_2'],
                'pemenang_pendaftaran_id' => $pemenang,
                'user_id'                 => Auth::id(),
            ]);

            // Transaksi mengubah data lain: status jadwal menjadi selesai
            $j->update(['status' => BracketService::STATUS_SELESAI]);

            // Navigasi bracket: teruskan pemenang ke slot pertandingan berikutnya (aturan bisnis no. 7)
            if ($j->next_match_id) {
                $kolom = $j->next_match_slot === 'peserta_2' ? 'peserta_2_id' : 'peserta_1_id';
                JadwalPertandingan::where('id', $j->next_match_id)->update([$kolom => $pemenang]);
            }

            return 'ok';
        });

        if ($hasil === 'sudah') {
            return redirect()->route('hasil-pertandingan.index', $kembali)
                ->with('error', 'Pertandingan ini sudah memiliki hasil.');
        }

        if ($hasil === 'belum_lengkap') {
            return redirect()->route('hasil-pertandingan.index', $kembali)
                ->with('error', 'Peserta pertandingan belum lengkap.');
        }

        return redirect()->route('hasil-pertandingan.index', $kembali)
            ->with('success', 'Hasil pertandingan berhasil disimpan. Pemenang otomatis maju ke babak berikutnya.');
    }

    /** Batalkan hasil (untuk koreksi salah input) */
    public function destroy($id): RedirectResponse
    {
        $hasil = HasilPertandingan::findOrFail($id);
        $jadwal = JadwalPertandingan::findOrFail($hasil->jadwal_pertandingan_id);
        $kembali = ['turnamen_id' => $jadwal->turnamen_id];

        if (DB::table('penetapan_juara')->where('turnamen_id', $jadwal->turnamen_id)->exists()) {
            return redirect()->route('hasil-pertandingan.index', $kembali)
                ->with('error', 'Hasil tidak dapat dibatalkan karena juara turnamen sudah ditetapkan. Batalkan penetapan juara terlebih dahulu.');
        }

        if ($jadwal->next_match_id
            && HasilPertandingan::where('jadwal_pertandingan_id', $jadwal->next_match_id)->exists()) {
            return redirect()->route('hasil-pertandingan.index', $kembali)
                ->with('error', 'Hasil tidak dapat dibatalkan karena pertandingan babak berikutnya sudah dimainkan. Batalkan hasil babak berikutnya terlebih dahulu.');
        }

        DB::transaction(function () use ($hasil, $jadwal) {
            // Kosongkan slot di pertandingan berikutnya
            if ($jadwal->next_match_id) {
                $kolom = $jadwal->next_match_slot === 'peserta_2' ? 'peserta_2_id' : 'peserta_1_id';
                JadwalPertandingan::where('id', $jadwal->next_match_id)->update([$kolom => null]);
            }

            $hasil->delete();
            $jadwal->update(['status' => BracketService::STATUS_TERJADWAL]);
        });

        return redirect()->route('hasil-pertandingan.index', $kembali)
            ->with('success', 'Hasil pertandingan dibatalkan. Anda dapat menginput ulang skornya.');
    }

    public function pesertaIndex(Request $request)
{
    $tournaments = Turnamen::with('kategoriKompetisi.game')
        ->orderByDesc('id')
        ->get();

    $query = HasilPertandingan::with([
        'turnamen.kategoriKompetisi.game',
        'jadwalPertandingan.peserta1.detailPendaftaran',
        'jadwalPertandingan.peserta2.detailPendaftaran',
        'pemenang.detailPendaftaran',
    ]);

    if ($request->filled('turnamen_id')) {
        $turnamenId = $request->turnamen_id;
        $query->where(function ($q) use ($turnamenId) {
            $q->where('turnamen_id', $turnamenId)
              ->orWhereHas('jadwalPertandingan', function ($jq) use ($turnamenId) {
                  $jq->where('turnamen_id', $turnamenId);
              });
        });
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->whereHas('pemenang', function ($pq) use ($search) {
                $pq->where('nama_tim', 'like', "%{$search}%")
                  ->orWhereHas('detailPendaftaran', function ($dq) use ($search) {
                      $dq->where('nama_anggota', 'like', "%{$search}%");
                  });
            })->orWhereHas('turnamen', function ($tq) use ($search) {
                $tq->where('nama_turnamen', 'like', "%{$search}%");
            });
        });
    }

    $results = $query->latest()->paginate(9)->withQueryString();

    return view('peserta.hasil-pertandingan.index', compact('results', 'tournaments'));
    }

    public function guestIndex()
    {
        $hasil = HasilPertandingan::with([
        'turnamen.kategoriKompetisi.game',
        'jadwalPertandingan.peserta1',
        'jadwalPertandingan.peserta2',
        'pemenang',
        ])
            ->latest()
            ->paginate(9);

        return view('guest.hasil-pertandingan', compact('hasil'));
    }

   // Menampilkan hasil pertandingan untuk peserta
public function pesertaIndex()
{

    $query = HasilPertandingan::with([
        'jadwalPertandingan.peserta1',
        'jadwalPertandingan.peserta2',
        'jadwalPertandingan.turnamen',
        'turnamen',
        'pemenang',
    ]);

    $results = $query->latest()->paginate(6);

    return view('peserta.hasil-pertandingan.index', compact('results'));
}
}
