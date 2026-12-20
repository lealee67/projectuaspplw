@extends('layouts.app')

@section('title', 'Laporan - ARCHAMP')

@push('styles')
<style>
    /* Memakai variabel warna dari layouts/app.blade.php (--navy, --gold, --border, --muted, --text) */
    .lp { max-width: 1250px; margin: 0 auto; }
    .lp h1 { font-size: 27px; font-weight: 800; color: var(--navy); margin-bottom: 6px; }
    .lp-sub { font-size: 13px; color: var(--muted); margin-bottom: 22px; }

    /* Filter */
    .lp-filter { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; background: #fff; border: 1px solid var(--border); border-radius: 12px; padding: 14px 16px; margin-bottom: 18px; }
    .lp-filter label { font-size: 13px; font-weight: 700; color: var(--navy); margin: 0; }
    .lp-filter select { flex: 1; min-width: 220px; max-width: 420px; padding: 8px 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 13px; font-family: inherit; background: #fff; }
    .lp-btn { display: inline-block; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; border: 1px solid var(--navy); background: var(--navy); color: #fff; cursor: pointer; font-family: inherit; }
    .lp-btn:hover { background: var(--navy-dark); color: #fff; }
    .lp-btn.ghost { background: #fff; color: var(--navy); }
    .lp-btn.ghost:hover { background: #F4F6FA; color: var(--navy); }

    /* Ringkasan */
    .lp-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 22px; }
    .lp-stat { background: #fff; border: 1px solid var(--border); border-left: 4px solid var(--gold); border-radius: 12px; padding: 14px 18px; }
    .lp-stat small { display: block; font-size: 12px; color: var(--muted); margin-bottom: 4px; }
    .lp-stat strong { font-size: 24px; font-weight: 800; color: var(--navy); line-height: 1.1; }

    /* Kartu laporan */
    .lp-card { background: #fff; border: 1px solid var(--border); border-radius: 12px; margin-bottom: 18px; overflow: hidden; }
    .lp-card-head { padding: 16px 20px 12px; border-bottom: 1px solid var(--border); }
    .lp-card-head h2 { font-size: 16px; font-weight: 800; color: var(--navy); margin: 0 0 3px; }
    .lp-card-head p { font-size: 12px; color: var(--muted); margin: 0; }
    .lp-table-wrap { overflow-x: auto; }
    .lp-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .lp-table th { background: #F4F6FA; color: #4A5A70; font-weight: 700; text-align: left; padding: 10px 16px; white-space: nowrap; }
    .lp-table td { padding: 11px 16px; border-top: 1px solid #EEF1F6; color: var(--text); vertical-align: middle; }
    .lp-table tbody tr:hover td { background: #FAFBFD; }
    .lp-table .num { text-align: center; }
    .lp-table th.num { text-align: center; }
    .lp-muted { color: var(--muted); }
    .lp-small { display: block; font-size: 12px; color: var(--muted); }
    .lp-empty { text-align: center; color: var(--muted); padding: 28px 16px !important; }

    /* Angka berwarna */
    .lp-ok { color: #1F7A4D; font-weight: 700; }
    .lp-no { color: #B42318; font-weight: 700; }
    .lp-wait { color: #A87512; font-weight: 700; }
    .lp-zero { color: #B7C0CD; }

    /* Bar kuota */
    .lp-bar { height: 5px; background: #EDF2F8; border-radius: 6px; margin-top: 6px; width: 110px; overflow: hidden; }
    .lp-bar span { display: block; height: 100%; background: var(--gold); }

    /* Hasil & juara */
    .lp-win { font-weight: 800; color: var(--navy); }
    .lp-score { font-weight: 800; color: var(--navy); text-align: center; white-space: nowrap; }
    .lp-medal { display: inline-block; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 20px; background: #EDF2F8; color: var(--navy); }
    .lp-medal.first { background: #FFF4D9; color: #8A5E0A; }

    @media (max-width: 900px) { .lp-stats { grid-template-columns: repeat(2, 1fr); } }
</style>
@endpush

@section('content')
@php
    $angka = fn ($v, $kelas) => (int) $v === 0 ? '<span class="lp-zero">0</span>' : '<span class="' . $kelas . '">' . (int) $v . '</span>';
    $juaraPerTurnamen = $juara->groupBy('nama_turnamen');
@endphp

<div class="lp">

    <h1>Laporan Rekapitulasi</h1>
    <p class="lp-sub">Ringkasan peserta, turnamen, hasil pertandingan, dan juara.</p>

    {{-- Filter turnamen (berlaku untuk laporan 1, 3, dan 4) --}}
    <form method="GET" action="{{ route('laporan.index') }}" class="lp-filter">
        <label for="turnamen_id">Turnamen</label>
        <select name="turnamen_id" id="turnamen_id" onchange="this.form.submit()">
            <option value="">Semua turnamen</option>
            @foreach ($daftarTurnamen as $t)
                <option value="{{ $t->id }}" @selected($turnamenId === (int) $t->id)>{{ $t->nama_turnamen }}</option>
            @endforeach
        </select>
        <button type="submit" class="lp-btn">Terapkan</button>
        <a href="{{ route('laporan.index') }}" class="lp-btn ghost">Reset</a>
    </form>

    {{-- Ringkasan --}}
    <div class="lp-stats">
        <div class="lp-stat">
            <small>Turnamen</small>
            <strong>{{ $pesertaPerTurnamen->count() }}</strong>
        </div>
        <div class="lp-stat">
            <small>Total pendaftar</small>
            <strong>{{ $pesertaPerTurnamen->sum('total_pendaftar') }}</strong>
        </div>
        <div class="lp-stat">
            <small>Peserta diterima</small>
            <strong>{{ $pesertaPerTurnamen->sum('diterima') }}</strong>
        </div>
        <div class="lp-stat">
            <small>Pertandingan selesai</small>
            <strong>{{ $hasilPertandingan->count() }}</strong>
        </div>
    </div>

    {{-- 1 --}}
    <section class="lp-card">
        <div class="lp-card-head">
            <h2>1. Jumlah peserta per turnamen</h2>
            <p>Total pendaftar berdasarkan status verifikasi, dibandingkan dengan kuota.</p>
        </div>
        <div class="lp-table-wrap">
            <table class="lp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Turnamen</th>
                        <th>Terisi / kuota</th>
                        <th class="num">Total daftar</th>
                        <th class="num">Diterima</th>
                        <th class="num">Ditolak</th>
                        <th class="num">Menunggu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesertaPerTurnamen as $r)
                        @php
                            $menunggu = $r->total_pendaftar - $r->diterima - $r->ditolak;
                            $persen = $r->kuota_peserta > 0 ? min(100, round($r->diterima / $r->kuota_peserta * 100)) : 0;
                        @endphp
                        <tr>
                            <td class="lp-muted">{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $r->nama_turnamen }}</strong>
                                <span class="lp-small">{{ $r->nama_game }}, {{ $r->nama_kategori }}</span>
                            </td>
                            <td>
                                {{ $r->diterima }} / {{ $r->kuota_peserta }}
                                <div class="lp-bar"><span style="width: {{ $persen }}%"></span></div>
                            </td>
                            <td class="num">{{ $r->total_pendaftar }}</td>
                            <td class="num">{!! $angka($r->diterima, 'lp-ok') !!}</td>
                            <td class="num">{!! $angka($r->ditolak, 'lp-no') !!}</td>
                            <td class="num">{!! $angka($menunggu, 'lp-wait') !!}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="lp-empty">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- 2 --}}
    <section class="lp-card">
        <div class="lp-card-head">
            <h2>2. Rekap turnamen per game</h2>
            <p>Jumlah kategori dan turnamen untuk tiap game (tidak terpengaruh filter).</p>
        </div>
        <div class="lp-table-wrap">
            <table class="lp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Game</th>
                        <th class="num">Jumlah kategori</th>
                        <th class="num">Jumlah turnamen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($turnamenPerGame as $r)
                        <tr>
                            <td class="lp-muted">{{ $loop->iteration }}</td>
                            <td><strong>{{ $r->nama_game }}</strong></td>
                            <td class="num">{!! (int) $r->jumlah_kategori === 0 ? '<span class="lp-zero">0</span>' : $r->jumlah_kategori !!}</td>
                            <td class="num">{!! (int) $r->jumlah_turnamen === 0 ? '<span class="lp-zero">0</span>' : '<strong>' . $r->jumlah_turnamen . '</strong>' !!}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="lp-empty">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- 3 --}}
    <section class="lp-card">
        <div class="lp-card-head">
            <h2>3. Rekap hasil pertandingan</h2>
            <p>Skor dan pemenang tiap pertandingan yang sudah selesai.</p>
        </div>
        <div class="lp-table-wrap">
            <table class="lp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Turnamen</th>
                        <th>Tanggal</th>
                        <th>Peserta 1</th>
                        <th class="num">Skor</th>
                        <th>Peserta 2</th>
                        <th>Pemenang</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($hasilPertandingan as $r)
                        @php $menang1 = ($r->pemenang === $r->peserta_1); @endphp
                        <tr>
                            <td class="lp-muted">{{ $loop->iteration }}</td>
                            <td>{{ $r->nama_turnamen }}</td>
                            <td>{{ $r->tanggal_pertandingan ? \Carbon\Carbon::parse($r->tanggal_pertandingan)->locale('id')->isoFormat('D MMM YYYY') : '-' }}</td>
                            <td class="{{ $menang1 ? 'lp-win' : '' }}">{{ $r->peserta_1 ?? '-' }}</td>
                            <td class="lp-score">{{ $r->skor_peserta_1 }} : {{ $r->skor_peserta_2 }}</td>
                            <td class="{{ ! $menang1 ? 'lp-win' : '' }}">{{ $r->peserta_2 ?? '-' }}</td>
                            <td><strong>{{ $r->pemenang }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="lp-empty">Belum ada hasil pertandingan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- 4 --}}
    <section class="lp-card">
        <div class="lp-card-head">
            <h2>4. Juara turnamen</h2>
            <p>Peringkat 1 sampai 3 untuk turnamen yang juaranya sudah ditetapkan.</p>
        </div>
        <div class="lp-table-wrap">
            <table class="lp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Turnamen</th>
                        <th>Juara 1</th>
                        <th>Juara 2</th>
                        <th>Juara 3</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($juaraPerTurnamen as $namaTurnamen => $baris)
                        @php
                            $j1 = optional($baris->firstWhere('peringkat', 1))->nama_peserta;
                            $j2 = optional($baris->firstWhere('peringkat', 2))->nama_peserta;
                            $j3 = optional($baris->firstWhere('peringkat', 3))->nama_peserta;
                        @endphp
                        <tr>
                            <td class="lp-muted">{{ $loop->iteration }}</td>
                            <td><strong>{{ $namaTurnamen }}</strong></td>
                            <td>@if ($j1) <span class="lp-medal first">{{ $j1 }}</span> @else <span class="lp-zero">-</span> @endif</td>
                            <td>@if ($j2) <span class="lp-medal">{{ $j2 }}</span> @else <span class="lp-zero">-</span> @endif</td>
                            <td>@if ($j3) <span class="lp-medal">{{ $j3 }}</span> @else <span class="lp-zero">-</span> @endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="lp-empty">Belum ada juara yang ditetapkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
