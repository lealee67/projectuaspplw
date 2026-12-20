<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\DetailPendaftaran;
use App\Models\KategoriKompetisi;
use App\Models\Turnamen;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    public function create()
    {
        $turnamen = Turnamen::with('kategoriKompetisi')
            ->where('status', 'dibuka')
            ->get();

        $kategoriKompetisi = KategoriKompetisi::all()->keyBy('id');

        return view('pendaftaran.create', compact('turnamen', 'kategoriKompetisi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'turnamen_id' => 'required|exists:turnamen,id',
            'nama_tim' => 'nullable|string|max:100',
            'anggota' => 'required|array|min:1',
            'anggota.*.nama_anggota' => 'required|string|max:100',
            'anggota.*.identitas_anggota' => ['required', 'string','regex:/^[0-9]{8,16}$/'],
            'anggota.*.posisi' => 'nullable|string|max:50'], [
            'anggota.*.identitas_anggota.regex' => 'Nomor identitas harus terdiri dari minimal 8 dan maksimal 16 digit angka.',
        ]);

        $pilihanTurnamen = Turnamen::with('kategoriKompetisi')->findOrFail($validated['turnamen_id']);

        if ($pilihanTurnamen->status !== 'dibuka') {
            return back()->withErrors([
                'turnamen_id' => 'Turnamen sudah tidak dibuka.'
            ])->withInput();
        }

        // cari kategori kompetisi
        $kategori = $pilihanTurnamen->kategoriKompetisi;

        if (!$kategori) {
            return back()->withErrors([
                'anggota' => 'Kategori kompetisi tidak ditemukan.'
            ])->withInput();
        }

        // cek tipe peserta
        $tipePeserta = strtolower($kategori->tipe_peserta);

        if (!in_array($tipePeserta, ['individu', 'tim'])) {
            return back()->withErrors([
                'anggota' => 'Tipe peserta tidak valid.'
            ])->withInput();
        }

        // cek jumlah anggota
        $jumlahAnggota = count($validated['anggota']);

        if (
            $jumlahAnggota < $kategori->minimal_anggota ||
            $jumlahAnggota > $kategori->maksimal_anggota
        ) {
            return back()->withErrors([
                'anggota' => 'Jumlah anggota tidak sesuai dengan ketentuan kategori.'
            ])->withInput();
        }

        // validasi nama tim
        if ($tipePeserta == 'tim') {
            $request->validate([
                'nama_tim' => 'required|string|max:100',
            ]);

            $validated['nama_tim'] = $request->nama_tim;
        } else {
            $validated['nama_tim'] = null;
        }

        // simpan pendaftaran dan anggota
        DB::transaction(function () use ($validated, $pilihanTurnamen) {
            $turnamen = Turnamen::where('id', $pilihanTurnamen->id)
                ->lockForUpdate()
                ->firstOrFail();

                if ($turnamen->status !== 'dibuka') {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'turnamen_id' => 'Turnamen sudah tidak dibuka.',
                    ]);
                }

            $jumlahPendaftar = $turnamen->pendaftaran()
                ->where('status', 'terdaftar')
                ->when($turnamen->biaya_pendaftaran > 0, function ($q) {
                        $q->whereHas('pembayaran', function ($p) {
                            $p->where('status', 'lunas');
                        });
                })
                ->count();

                if ($jumlahPendaftar >= $turnamen->kuota_peserta) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'turnamen_id' => 'Maaf, kuota turnamen sudah penuh.',
                    ]);
                }

            $pendaftaran = Pendaftaran::create([
                'turnamen_id' => $turnamen->id,
                'user_id' => Auth::id(),
                'nama_tim' => $validated['nama_tim'] ?? null,
                'status' => 'menunggu',
            ]);

            foreach ($validated['anggota'] as $anggota) {
                DetailPendaftaran::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'nama_anggota' => $anggota['nama_anggota'],
                    'identitas_anggota' => $anggota['identitas_anggota'],
                    'posisi' => $anggota['posisi'] ?? null,
                ]);
            }
        });

        return redirect()->route('pendaftaran.index')
            ->with('success', 'Pendaftaran berhasil dikirim!');
    }

    public function index()
    {
        $query = Pendaftaran::with([
        'turnamen.kategoriKompetisi.game',
        'detailPendaftaran',
        'pembayaran'
        ])->where('user_id', Auth::id());

    $semuaPendaftaran = (clone $query)->get();

    $totalCount = $semuaPendaftaran->count();

    $pendingCount = $semuaPendaftaran
        ->where('status', 'menunggu')
        ->count();

    $perluBayarCount = $semuaPendaftaran->filter(function ($p) {
        return $p->status === 'menunggu pembayaran'
            && $p->turnamen->biaya_pendaftaran > 0
            && !$p->pembayaran;
    })->count();

    $selesaiCount = $semuaPendaftaran->filter(function ($p) {
        return $p->status === 'terdaftar'
            && (
                $p->turnamen->biaya_pendaftaran <= 0
                || ($p->pembayaran && $p->pembayaran->status === 'lunas')
            );
    })->count();

    $filter = request('filter', 'all');

        if ($filter === 'menunggu') {
            $query->where('status', 'menunggu');
        } elseif ($filter === 'perlu-dibayar') {
            $query->where('status', 'menunggu pembayaran')
                ->whereHas('turnamen', function ($q) {
                    $q->where('biaya_pendaftaran', '>', 0);
                })
                ->whereDoesntHave('pembayaran');
        } elseif ($filter === 'selesai') {
            $query->where('status', 'terdaftar')
                ->where(function ($q) {
                    $q->whereHas('turnamen', function ($subQuery) {
                        $subQuery->where('biaya_pendaftaran', '<=', 0);
                    })->orWhereHas('pembayaran', function ($subQuery) {
                        $subQuery->where('status', 'lunas');
                    });
                });
        }

    $pendaftaran = $query->latest()->paginate(10)->withQueryString();

    return view('pendaftaran.index', compact(
        'pendaftaran',
        'totalCount',
        'pendingCount',
        'perluBayarCount',
        'selesaiCount',
        'filter'
    ));
    }
}
