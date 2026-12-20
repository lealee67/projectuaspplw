<?php

namespace App\Http\Controllers;

use App\Models\Turnamen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Halaman read-only untuk peserta: melihat turnamen yang sedang berlangsung
 * (serta yang dibuka dan yang sudah selesai).
 */
class KompetisiController extends Controller
{
    // Tab yang tersedia; default "berlangsung"
    private const TAB = ['berlangsung', 'dibuka', 'selesai'];

    // Sesuaikan dengan nilai status buatan Anggota 1 dan 2
    private const STATUS_TERDAFTAR = 'terdaftar';

    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), self::TAB, true)
            ? $request->query('status')
            : 'berlangsung';

        $turnamen = Turnamen::with('kategoriKompetisi.game')
            ->withCount([
                'pendaftaran as peserta_diterima_count' => function ($q) {
                    $q->where('status', self::STATUS_TERDAFTAR)
                        ->where(function ($query) {
                            $query->whereHas('turnamen', function ($t) {
                                $t->where('biaya_pendaftaran', '<=', 0);
                            })->orWhereHas('pembayaran', function ($p) {
                                $p->where('status', 'lunas');
                            });
                        });
                },
            ])
            ->where('status', $status)
            ->orderBy('tanggal_mulai')
            ->paginate(9)
            ->withQueryString();

        // Jumlah turnamen per tab (ditampilkan sebagai angka di tab)
        $jumlah = Turnamen::whereIn('status', self::TAB)
            ->select('status', DB::raw('COUNT(*) AS total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('kompetisi.index', [
            'turnamen' => $turnamen,
            'status'   => $status,
            'tab'      => self::TAB,
            'jumlah'   => $jumlah,
        ]);
    }

    public function show(Turnamen $turnamen): View
    {
        $turnamen->load('kategoriKompetisi.game');

        // Pendaftaran milik user yang sedang login pada turnamen ini (jika ada)
        $pendaftaranSaya = DB::table('pendaftaran')
            ->where('turnamen_id', $turnamen->id)
            ->where('user_id', Auth::id())
            ->first();

        $jadwal = DB::table('jadwal_pertandingan as j')
            ->leftJoin('pendaftaran as p1', 'p1.id', '=', 'j.peserta_1_id')
            ->leftJoin('pendaftaran as p2', 'p2.id', '=', 'j.peserta_2_id')
            ->leftJoin('hasil_pertandingan as h', 'h.jadwal_pertandingan_id', '=', 'j.id')
            ->where('j.turnamen_id', $turnamen->id)
            ->selectRaw("
                j.id, j.tanggal_pertandingan, j.jam_pertandingan, j.mode_pelaksanaan,
                j.lokasi, j.link_pertandingan, j.status,
                j.peserta_1_id, j.peserta_2_id,
                {$this->namaPeserta('p1')} AS peserta_1,
                {$this->namaPeserta('p2')} AS peserta_2,
                h.skor_peserta_1, h.skor_peserta_2, h.pemenang_pendaftaran_id
            ")
            ->orderBy('j.tanggal_pertandingan')
            ->orderBy('j.jam_pertandingan')
            ->orderBy('j.id')
            ->get();

        $juara = DB::table('penetapan_juara as pj')
            ->join('pendaftaran as p', 'p.id', '=', 'pj.pendaftaran_id')
            ->where('pj.turnamen_id', $turnamen->id)
            ->selectRaw("pj.peringkat, {$this->namaPeserta('p')} AS nama_peserta")
            ->orderBy('pj.peringkat')
            ->get();

        $jumlahPeserta = DB::table('pendaftaran')
            ->where('turnamen_id', $turnamen->id)
            ->where('status', self::STATUS_TERDAFTAR)
            ->where(function ($query) use ($turnamen) {
                if ($turnamen->biaya_pendaftaran <= 0) {
                    $query->whereRaw('1 = 1');
                } else {
                    $query->whereExists(function ($subquery) {
                        $subquery->select(DB::raw(1))
                            ->from('pembayaran')
                            ->whereColumn('pembayaran.pendaftaran_id', 'pendaftaran.id')
                            ->where('pembayaran.status', 'lunas');
                    });
                }
            })
            ->count();

        return view('kompetisi.show', compact('turnamen', 'pendaftaranSaya', 'jadwal', 'juara', 'jumlahPeserta'));
    }

    /** Nama tim; untuk individu (nama_tim kosong) pakai nama anggota pertama */
    private function namaPeserta(string $alias): string
    {
        return "COALESCE($alias.nama_tim, (
            SELECT d.nama_anggota FROM detail_pendaftaran d
            WHERE d.pendaftaran_id = $alias.id ORDER BY d.id LIMIT 1
        ))";
    }
}
