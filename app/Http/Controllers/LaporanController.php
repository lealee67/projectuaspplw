<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Laporan rekapitulasi memakai Query Builder (DB::table), bukan Eloquent.
 */
class LaporanController extends Controller
{
    // Sesuaikan dengan nilai status buatan Anggota 1
    private const STATUS_TERDAFTAR = 'terdaftar';
    private const STATUS_DITOLAK = 'ditolak';

    public function index(Request $request): View
    {
        $turnamenId = $request->integer('turnamen_id'); // 0 jika tidak dipilih

        return view('laporan.index', [
            'daftarTurnamen'   => DB::table('turnamen')->orderBy('nama_turnamen')->get(['id', 'nama_turnamen']),
            'turnamenId'       => $turnamenId,
            'pesertaPerTurnamen' => $this->pesertaPerTurnamen($turnamenId),
            'turnamenPerGame'  => $this->turnamenPerGame(),
            'hasilPertandingan' => $this->hasilPertandingan($turnamenId),
            'juara'            => $this->juara($turnamenId),
        ]);
    }

    /** 1. Jumlah peserta per turnamen (join berantai + groupBy + agregat) */
    private function pesertaPerTurnamen(int $turnamenId)
    {
        return DB::table('turnamen as t')
            ->join('kategori_kompetisi as k', 'k.id', '=', 't.kategori_kompetisi_id')
            ->join('games as g', 'g.id', '=', 'k.game_id')
            ->leftJoin('pendaftaran as p', 'p.turnamen_id', '=', 't.id')
            ->when($turnamenId, fn ($q) => $q->where('t.id', $turnamenId))
            ->select(
                't.id',
                't.nama_turnamen',
                'g.nama_game',
                'k.nama_kategori',
                't.kuota_peserta',
                DB::raw('COUNT(p.id) AS total_pendaftar'),
                DB::raw("SUM(CASE WHEN p.status = '" . self::STATUS_TERDAFTAR . "' AND (
                t.biaya_pendaftaran <= 0
                OR EXISTS (
                    SELECT 1
                    FROM pembayaran py
                    WHERE py.pendaftaran_id = p.id
                    AND py.status = 'lunas'
                )
            )
                THEN 1
                ELSE 0
                END
                ) AS diterima"),
                DB::raw("SUM(CASE WHEN p.status = '" . self::STATUS_DITOLAK . "' THEN 1 ELSE 0 END) AS ditolak")
            )
            ->groupBy('t.id', 't.nama_turnamen', 'g.nama_game', 'k.nama_kategori', 't.kuota_peserta')
            ->orderBy('t.id')
            ->get();
    }

    /** 2. Rekap jumlah kategori dan turnamen per game (hierarki games -> kategori -> turnamen) */
    private function turnamenPerGame()
    {
        return DB::table('games as g')
            ->leftJoin('kategori_kompetisi as k', 'k.game_id', '=', 'g.id')
            ->leftJoin('turnamen as t', 't.kategori_kompetisi_id', '=', 'k.id')
            ->select(
                'g.id',
                'g.nama_game',
                DB::raw('COUNT(DISTINCT k.id) AS jumlah_kategori'),
                DB::raw('COUNT(DISTINCT t.id) AS jumlah_turnamen')
            )
            ->groupBy('g.id', 'g.nama_game')
            ->orderByDesc('jumlah_turnamen')
            ->get();
    }

    /** 3. Rekap hasil pertandingan (skor dan pemenang) */
    private function hasilPertandingan(int $turnamenId)
    {
        return DB::table('hasil_pertandingan as h')
            ->join('jadwal_pertandingan as j', 'j.id', '=', 'h.jadwal_pertandingan_id')
            ->join('turnamen as t', 't.id', '=', 'h.turnamen_id')
            ->leftJoin('pendaftaran as p1', 'p1.id', '=', 'j.peserta_1_id')
            ->leftJoin('pendaftaran as p2', 'p2.id', '=', 'j.peserta_2_id')
            ->join('pendaftaran as pw', 'pw.id', '=', 'h.pemenang_pendaftaran_id')
            ->when($turnamenId, fn ($q) => $q->where('t.id', $turnamenId))
            ->selectRaw("
                t.nama_turnamen,
                j.tanggal_pertandingan,
                {$this->namaPeserta('p1')} AS peserta_1,
                {$this->namaPeserta('p2')} AS peserta_2,
                h.skor_peserta_1,
                h.skor_peserta_2,
                {$this->namaPeserta('pw')} AS pemenang
            ")
            ->orderBy('t.id')
            ->orderBy('j.tanggal_pertandingan')
            ->orderBy('j.id')
            ->get();
    }

    /** 4. Daftar juara per turnamen */
    private function juara(int $turnamenId)
    {
        return DB::table('penetapan_juara as pj')
            ->join('turnamen as t', 't.id', '=', 'pj.turnamen_id')
            ->join('pendaftaran as p', 'p.id', '=', 'pj.pendaftaran_id')
            ->when($turnamenId, fn ($q) => $q->where('t.id', $turnamenId))
            ->selectRaw("
                t.nama_turnamen,
                pj.peringkat,
                {$this->namaPeserta('p')} AS nama_peserta
            ")
            ->orderBy('t.id')
            ->orderBy('pj.peringkat')
            ->get();
    }

    /** Nama tim; untuk pendaftaran individu (nama_tim kosong) pakai nama anggota pertama */
    private function namaPeserta(string $alias): string
    {
        return "COALESCE($alias.nama_tim, (
            SELECT d.nama_anggota FROM detail_pendaftaran d
            WHERE d.pendaftaran_id = $alias.id ORDER BY d.id LIMIT 1
        ))";
    }

    public function pesertaIndex(Request $request): View
{
    $turnamenId = $request->integer('turnamen_id');
    $userId = Auth::id();

    $pendaftaranSaya = DB::table('pendaftaran as p')
        ->join('turnamen as t', 't.id', '=', 'p.turnamen_id')
        ->join('kategori_kompetisi as k', 'k.id', '=', 't.kategori_kompetisi_id')
        ->join('games as g', 'g.id', '=', 'k.game_id')
        ->leftJoin('penetapan_juara as pj', function ($join) {
            $join->on('pj.turnamen_id', '=', 'p.turnamen_id')
                ->on('pj.pendaftaran_id', '=', 'p.id');
        })
        ->where('p.user_id', $userId)
        ->when($turnamenId, fn ($q) => $q->where('t.id', $turnamenId))
        ->selectRaw("
            p.id AS pendaftaran_id,
            p.turnamen_id,
            p.status AS status_pendaftaran,
            {$this->namaPeserta('p')} AS nama_peserta,
            t.nama_turnamen,
            k.nama_kategori,
            g.nama_game,
            pj.peringkat,
            (SELECT COUNT(*) FROM jadwal_pertandingan j
                WHERE j.turnamen_id = p.turnamen_id
                  AND j.status = 'selesai'
                  AND (j.peserta_1_id = p.id OR j.peserta_2_id = p.id)) AS main,
            (SELECT COUNT(*) FROM hasil_pertandingan h
                WHERE h.turnamen_id = p.turnamen_id
                  AND h.pemenang_pendaftaran_id = p.id) AS menang
        ")
        ->orderByDesc('p.id')
        ->get()
        ->map(function ($row) {
            $row->kalah = max(0, (int) $row->main - (int) $row->menang);
            return $row;
        });

    $pendaftaranIdsSaya = $pendaftaranSaya->pluck('pendaftaran_id')->all();

    $hasilPertandinganSaya = empty($pendaftaranIdsSaya)
        ? collect()
        : DB::table('hasil_pertandingan as h')
            ->join('jadwal_pertandingan as j', 'j.id', '=', 'h.jadwal_pertandingan_id')
            ->join('turnamen as t', 't.id', '=', 'h.turnamen_id')
            ->leftJoin('pendaftaran as p1', 'p1.id', '=', 'j.peserta_1_id')
            ->leftJoin('pendaftaran as p2', 'p2.id', '=', 'j.peserta_2_id')
            ->join('pendaftaran as pw', 'pw.id', '=', 'h.pemenang_pendaftaran_id')
            ->where(function ($q) use ($pendaftaranIdsSaya) {
                $q->whereIn('j.peserta_1_id', $pendaftaranIdsSaya)
                    ->orWhereIn('j.peserta_2_id', $pendaftaranIdsSaya);
            })
            ->when($turnamenId, fn ($q) => $q->where('t.id', $turnamenId))
            ->selectRaw("
                t.nama_turnamen,
                j.tanggal_pertandingan,
                {$this->namaPeserta('p1')} AS peserta_1,
                {$this->namaPeserta('p2')} AS peserta_2,
                h.skor_peserta_1,
                h.skor_peserta_2,
                {$this->namaPeserta('pw')} AS pemenang,
                h.pemenang_pendaftaran_id
            ")
            ->orderByDesc('j.tanggal_pertandingan')
            ->orderByDesc('j.id')
            ->get();

    return view('peserta.laporan.index', [
        'daftarTurnamen'         => DB::table('turnamen')->orderBy('nama_turnamen')->get(['id', 'nama_turnamen']),
        'turnamenId'             => $turnamenId,
        'pendaftaranSaya'        => $pendaftaranSaya,
        'pendaftaranIdsSaya'     => $pendaftaranIdsSaya,
        'hasilPertandinganSaya'  => $hasilPertandinganSaya,
        'juara'                  => $this->juara($turnamenId),
    ]);
}
}
