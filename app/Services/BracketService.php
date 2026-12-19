<?php

namespace App\Services;

use App\Models\HasilPertandingan;
use App\Models\JadwalPertandingan;
use App\Models\Pendaftaran;
use App\Models\Turnamen;
use DomainException;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Logika bracket single elimination (dipakai T3 Jadwal dan T4 Hasil).
 *
 * Struktur pohon: pertandingan FINAL dibuat lebih dulu (id terkecil), lalu babak sebelumnya.
 * Tiap pertandingan menunjuk ke pertandingan berikutnya lewat next_match_id,
 * dan next_match_slot ('peserta_1' / 'peserta_2') menentukan slot yang diisi pemenang.
 */
class BracketService
{
    public const STATUS_TERDAFTAR  = 'terdaftar';
    public const STATUS_TERJADWAL = 'terjadwal';
    public const STATUS_SELESAI   = 'selesai';

    /**
     * Susun bracket otomatis dari peserta yang terdaftar.
     * Jika jumlah peserta bukan pangkat 2, sebagian peserta mendapat BYE
     * (langsung maju ke babak berikutnya tanpa bertanding).
     *
     * @return int jumlah pertandingan yang dibuat
     */
    public function generate(Turnamen $turnamen, int $userId): int
    {
        return DB::transaction(function () use ($turnamen, $userId) {
            $turnamen = Turnamen::lockForUpdate()->findOrFail($turnamen->id);

            if (JadwalPertandingan::where('turnamen_id', $turnamen->id)->exists()) {
                throw new DomainException('Jadwal turnamen ini sudah disusun. Reset jadwal terlebih dahulu jika ingin menyusun ulang.');
            }

            $peserta = Pendaftaran::where('turnamen_id', $turnamen->id)
                ->where('status', self::STATUS_TERDAFTAR)
                ->where(function ($query) use ($turnamen) {
                    $query->whereHas('turnamen', function ($q) {
                        $q->where('biaya_pendaftaran', '<=', 0);
                    })->orWhereHas('pembayaran', function ($q) {
                        $q->where('status', 'lunas');
                    });
                })
                ->pluck('id')
                ->shuffle()
                ->values();

            $n = $peserta->count();
            if ($n < 2) {
                throw new DomainException('Minimal 2 peserta berstatus terdaftar untuk menyusun bracket.');
            }

            // size = pangkat 2 terkecil >= n, rounds = jumlah babak
            $size = 2;
            $rounds = 1;
            while ($size < $n) {
                $size *= 2;
                $rounds++;
            }

            $leafDepth = $rounds - 1;   // kedalaman babak pertama (0 = final)
            $leafCount = intdiv($size, 2);

            // Pasangan babak pertama + peserta yang mendapat BYE
            $leaf = [];
            $prefill = [];
            for ($i = 0; $i < $leafCount; $i++) {
                $a = $peserta->get($i);
                $b = $peserta->get($leafCount + $i); // null jika BYE
                $leaf[$i] = [$a, $b];

                if ($b === null && $leafDepth > 0) {
                    $slot = ($i % 2 === 0) ? 'peserta_1_id' : 'peserta_2_id';
                    $prefill[intdiv($i, 2)][$slot] = $a;
                }
            }

            $ids = [];
            $jumlah = 0;

            for ($depth = 0; $depth <= $leafDepth; $depth++) {
                // Tiap babak maju 1 hari dari tanggal mulai, tidak melewati tanggal selesai
                $tanggal = $turnamen->tanggal_mulai->copy()->addDays($leafDepth - $depth);
                if ($tanggal->gt($turnamen->tanggal_selesai)) {
                    $tanggal = $turnamen->tanggal_selesai->copy();
                }

                for ($j = 0; $j < (2 ** $depth); $j++) {
                    $data = [
                        'turnamen_id'          => $turnamen->id,
                        'peserta_1_id'         => null,
                        'peserta_2_id'         => null,
                        'next_match_id'        => null,
                        'next_match_slot'      => null,
                        'user_id'              => $userId,
                        'tanggal_pertandingan' => $tanggal->toDateString(),
                        'jam_pertandingan'     => '09:00:00',
                        'mode_pelaksanaan'     => 'online',
                        'status'               => self::STATUS_TERJADWAL,
                    ];

                    if ($depth > 0) {
                        $data['next_match_id']   = $ids[$depth - 1][intdiv($j, 2)];
                        $data['next_match_slot'] = ($j % 2 === 0) ? 'peserta_1' : 'peserta_2';
                    }

                    if ($depth === $leafDepth) {
                        [$a, $b] = $leaf[$j];
                        if ($b === null && $depth > 0) {
                            continue; // BYE: tidak ada pertandingan, peserta langsung maju
                        }
                        $data['peserta_1_id'] = $a;
                        $data['peserta_2_id'] = $b;
                    } elseif ($depth === $leafDepth - 1) {
                        $data = array_merge($data, $prefill[$j] ?? []);
                    }

                    $match = JadwalPertandingan::create($data);
                    $ids[$depth][$j] = $match->id;
                    $jumlah++;
                }
            }

            // Transaksi mengubah data lain: turnamen mulai berlangsung
            $turnamen->update(['status' => 'berlangsung']);

            return $jumlah;
        });
    }

    /** Hapus seluruh jadwal turnamen (hanya jika belum ada hasil) */
    public function reset(Turnamen $turnamen): void
    {
        DB::transaction(function () use ($turnamen) {
            if (HasilPertandingan::where('turnamen_id', $turnamen->id)->exists()) {
                throw new DomainException('Jadwal tidak dapat direset karena sudah ada hasil pertandingan. Batalkan hasilnya terlebih dahulu.');
            }

            // Lepas referensi next_match_id dulu supaya FK ke dirinya sendiri tidak menghalangi
            JadwalPertandingan::where('turnamen_id', $turnamen->id)->update(['next_match_id' => null]);
            JadwalPertandingan::where('turnamen_id', $turnamen->id)->delete();

            $turnamen->update(['status' => 'ditutup']);
        });
    }

    /** Daftar pertandingan dikelompokkan per babak (babak pertama lebih dulu, final terakhir) */
    public function rondePerTurnamen(int $turnamenId): Collection
    {
        $rows = $this->query()->where('j.turnamen_id', $turnamenId)->orderBy('j.id')->get();

        if ($rows->isEmpty()) {
            return collect();
        }

        $next = $rows->pluck('next_match_id', 'id');

        $depth = function ($id) use ($next) {
            $d = 0;
            while (($n = $next[$id] ?? null) !== null) {
                $id = $n;
                $d++;
            }
            return $d;
        };

        return $rows
            ->groupBy(fn ($r) => $depth($r->id))
            ->sortKeysDesc()
            ->map(fn ($matches, $d) => [
                'depth'   => (int) $d,
                'label'   => self::labelBabak((int) $d),
                'matches' => $matches->values(),
            ])
            ->values();
    }

    /** Satu pertandingan lengkap dengan nama peserta dan hasilnya */
    public function detail(int $jadwalId): ?object
    {
        return $this->query()->where('j.id', $jadwalId)->first();
    }

    public static function labelBabak(int $depth): string
    {
        return match (true) {
            $depth === 0 => 'Final',
            $depth === 1 => 'Semifinal',
            $depth === 2 => 'Perempat final',
            default      => 'Babak ' . (2 ** ($depth + 1)) . ' besar',
        };
    }

    private function query(): Builder
    {
        return DB::table('jadwal_pertandingan as j')
            ->leftJoin('pendaftaran as p1', 'p1.id', '=', 'j.peserta_1_id')
            ->leftJoin('pendaftaran as p2', 'p2.id', '=', 'j.peserta_2_id')
            ->leftJoin('hasil_pertandingan as h', 'h.jadwal_pertandingan_id', '=', 'j.id')
            ->selectRaw("
                j.id, j.turnamen_id, j.peserta_1_id, j.peserta_2_id,
                j.next_match_id, j.next_match_slot,
                j.tanggal_pertandingan, j.jam_pertandingan,
                j.mode_pelaksanaan, j.lokasi, j.link_pertandingan, j.status,
                h.id AS hasil_id, h.skor_peserta_1, h.skor_peserta_2, h.pemenang_pendaftaran_id,
                {$this->namaPeserta('p1')} AS nama_1,
                {$this->namaPeserta('p2')} AS nama_2
            ");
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
