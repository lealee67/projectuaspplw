@extends('layouts.app')

@section('title', 'Penetapan Juara - ARCHAMP')

@push('styles')
<style>
    .juara-wrapper { max-width: 1200px; }

    .juara-btn-back { display: inline-flex; align-items: center; gap: 6px; background: var(--white); color: var(--navy); border: 1px solid var(--border); border-radius: 9px; padding: 8px 14px; font-size: 13px; font-weight: 700; text-decoration: none; margin-bottom: 18px; }
    .juara-btn-back:hover { border-color: var(--navy); background: #F8FAFC; color: var(--navy); }

    /* Header */
    .juara-header { margin-bottom: 20px; }
    .juara-badges { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 8px; }
    .juara-game-badge { background: #EEF3F9; color: var(--navy); font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 20px; }
    .juara-chip { font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; white-space: nowrap; }
    .juara-chip.wait  { background: #FFF5DE; color: #8A5E0A; }
    .juara-chip.ready { background: #E3ECF8; color: var(--navy); }
    .juara-chip.done  { background: #DCFCE7; color: #15803D; }
    .juara-title { font-size: 24px; font-weight: 800; color: var(--navy); margin: 0; }
    .juara-subtitle { font-size: 13px; color: var(--muted); margin: 4px 0 0; }

    /* Pesan */
    .juara-alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 16px; line-height: 1.7; }
    .juara-alert.ok { background: #DCFCE7; color: #15803D; }
    .juara-alert.err { background: #FEE4E2; color: #B42318; }
    .juara-alert.info { background: #E3ECF8; color: #1D3F6B; }
    .juara-alert ul { margin: 0; padding-left: 18px; }

    .juara-notice { background: #FFF8E6; border: 1px solid #F3DFA8; border-left: 4px solid var(--gold); border-radius: 12px; padding: 14px 18px; margin-bottom: 18px; font-size: 13px; color: #6B4E0F; line-height: 1.7; }
    .juara-notice strong { color: #4F3A08; }
    .juara-notice-links { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }

    /* Juara saat ini */
    .juara-podium { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 18px; }
    .juara-place { background: var(--white); border: 1px solid var(--border); border-radius: 12px; padding: 14px 18px; }
    .juara-place small { display: flex; align-items: center; gap: 7px; font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; }
    .juara-place strong { font-size: 16px; font-weight: 800; color: var(--navy); }
    .juara-place.first { background: #FFF8E6; border-color: var(--gold); }

    .juara-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; flex-shrink: 0; }
    .juara-dot.p1 { background: #D9A21B; }
    .juara-dot.p2 { background: #94A3B8; }
    .juara-dot.p3 { background: #B7793A; }

    /* Layout dua kolom */
    .juara-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 18px; align-items: start; }

    .juara-card { background: var(--white); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }
    .juara-card-head { padding: 15px 20px 11px; border-bottom: 1px solid var(--border); }
    .juara-card-head h2 { font-size: 16px; font-weight: 800; color: var(--navy); margin: 0 0 2px; }
    .juara-card-head p { font-size: 12px; color: var(--muted); margin: 0; }
    .juara-card-body { padding: 18px 20px 20px; }

    /* Tabel rekap */
    .juara-table-wrap { overflow-x: auto; }
    .juara-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .juara-table th { background: #F4F6FA; color: #4A5A70; font-weight: 700; text-align: left; padding: 10px 16px; white-space: nowrap; }
    .juara-table td { padding: 11px 16px; border-top: 1px solid #EEF1F6; color: var(--text); vertical-align: middle; }
    .juara-table .num { text-align: center; }
    .juara-table tbody tr:hover td { background: #FAFBFD; }
    .juara-muted { color: var(--muted); }
    .juara-ok { color: #15803D; font-weight: 700; }
    .juara-no { color: #B42318; font-weight: 700; }
    .juara-empty { text-align: center; color: var(--muted); padding: 28px 16px !important; }
    .juara-medal { display: inline-block; margin-left: 8px; font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 20px; background: #EDF2F8; color: var(--navy); }
    .juara-medal.first { background: #FFF4D9; color: #8A5E0A; }

    /* Form */
    .juara-field { margin-bottom: 16px; }
    .juara-field label { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
    .juara-field label small { font-weight: 600; color: var(--muted); }
    .juara-field select { width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 9px; font-size: 13px; font-family: inherit; background: #fff; color: var(--text); }
    .juara-field select:disabled { background: #F1F4F8; color: #94A3B8; cursor: not-allowed; }
    .juara-field select.invalid { border-color: #B42318; }
    .juara-error { color: #B42318; font-size: 12px; margin-top: 5px; }
    .juara-help { font-size: 12px; color: var(--muted); line-height: 1.7; margin: 0 0 14px; }

    .juara-actions { display: flex; flex-wrap: wrap; gap: 8px; }
    .juara-btn { display: inline-flex; align-items: center; justify-content: center; padding: 10px 18px; border-radius: 9px; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; font-family: inherit; background: var(--navy); color: #fff; border: 1px solid var(--navy); }
    .juara-btn:hover { background: var(--navy-dark); color: var(--gold); }
    .juara-btn:disabled { background: #CBD5E1; border-color: #CBD5E1; color: #fff; cursor: not-allowed; }
    .juara-btn.ghost { background: var(--white); color: var(--navy); border-color: var(--border); }
    .juara-btn.ghost:hover { border-color: var(--navy); background: #F8FAFC; color: var(--navy); }
    .juara-btn.danger { background: var(--white); color: #B42318; border-color: #F1C0BB; }
    .juara-btn.danger:hover { background: #FEE4E2; color: #B42318; }
    .juara-btn.small { padding: 7px 13px; }

    @media (max-width: 900px) {
        .juara-grid { grid-template-columns: 1fr; }
        .juara-podium { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
@php
    $sudah = $juara->isNotEmpty();
    [$kelasTahap, $teksTahap] = $sudah ? ['done', 'Juara ditetapkan'] : ($siap ? ['ready', 'Siap ditetapkan'] : ['wait', 'Belum siap']);
    $peringkatById = $juara->mapWithKeys(fn ($j) => [$j->pendaftaran_id => $j->peringkat]);
    $kembali = ['turnamen_id' => $turnamen->id];
@endphp

<div class="juara-wrapper">

    <a href="{{ route('penetapan-juara.index') }}" class="juara-btn-back">&larr; Kembali</a>

    <div class="juara-header">
        <div class="juara-badges">
            <span class="juara-game-badge">{{ $turnamen->kategoriKompetisi->game->nama_game ?? 'Umum' }}</span>
            <span class="juara-chip {{ $kelasTahap }}">{{ $teksTahap }}</span>
        </div>
        <h1 class="juara-title">{{ $turnamen->nama_turnamen }}</h1>
        <p class="juara-subtitle">{{ $turnamen->kategoriKompetisi->nama_kategori ?? '-' }}</p>
    </div>

    @if (session('success'))
        <div class="juara-alert ok">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="juara-alert err">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="juara-alert err">
            <ul>
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    @unless ($siap)
        <div class="juara-notice">
            <strong>Juara belum dapat ditetapkan.</strong>
            Pastikan jadwal sudah disusun dan semua pertandingan berstatus selesai.
            <div class="juara-notice-links">
                <a href="{{ route('jadwal-pertandingan.index', $kembali) }}" class="juara-btn ghost small">Atur jadwal</a>
                <a href="{{ route('hasil-pertandingan.index', $kembali) }}" class="juara-btn ghost small">Input hasil</a>
            </div>
        </div>
    @endunless

    {{-- Juara yang sudah ditetapkan --}}
    @if ($sudah)
        <div class="juara-podium">
            @foreach ($juara as $peringkat => $j)
                <div class="juara-place {{ $peringkat == 1 ? 'first' : '' }}">
                    <small><span class="juara-dot p{{ $peringkat }}"></span>Juara {{ $peringkat }}</small>
                    <strong>{{ optional($rekap->firstWhere('id', $j->pendaftaran_id))->nama_peserta ?? '-' }}</strong>
                </div>
            @endforeach
        </div>
    @endif

    <div class="juara-grid">

        {{-- Rekap hasil --}}
        <section class="juara-card">
            <div class="juara-card-head">
                <h2>Rekapitulasi hasil</h2>
                <p>Peserta yang diterima, diurutkan dari kemenangan terbanyak.</p>
            </div>
            <div class="juara-table-wrap">
                <table class="juara-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Peserta</th>
                            <th class="num">Main</th>
                            <th class="num">Menang</th>
                            <th class="num">Kalah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekap as $r)
                            @php $rank = $peringkatById->get($r->id); @endphp
                            <tr>
                                <td class="juara-muted">{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $r->nama_peserta }}</strong>
                                    @if ($rank)
                                        <span class="juara-medal {{ $rank == 1 ? 'first' : '' }}">Juara {{ $rank }}</span>
                                    @endif
                                </td>
                                <td class="num">{{ $r->main }}</td>
                                <td class="num"><span class="juara-ok">{{ $r->menang }}</span></td>
                                <td class="num"><span class="{{ $r->kalah > 0 ? 'juara-no' : 'juara-muted' }}">{{ $r->kalah }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="juara-empty">
                                    Belum ada peserta yang diterima.
                                    @if (Route::has('verifikasi-pendaftaran.index'))
                                        <br><a href="{{ route('verifikasi-pendaftaran.index') }}">Verifikasi pendaftaran</a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Form penetapan --}}
        <section class="juara-card">
            <div class="juara-card-head">
                <h2>Tetapkan juara</h2>
                <p>Pilih peserta untuk tiap peringkat.</p>
            </div>
            <div class="juara-card-body">

                @if (! empty($saran) && ! $sudah && $siap)
                    <div class="juara-alert info">
                        Juara 1 dan 2 sudah diisi otomatis dari hasil final. Juara 3 dipilih manual jika ada.
                    </div>
                @endif

                <form action="{{ route('penetapan-juara.store', $turnamen) }}" method="POST">
                    @csrf

                    @foreach ([1 => true, 2 => true, 3 => false] as $peringkat => $wajib)
                        @php
                            $field = "juara_$peringkat";
                            $sekarang = optional($juara->get($peringkat))->pendaftaran_id;
                        @endphp
                        <div class="juara-field">
                            <label for="{{ $field }}">
                                <span class="juara-dot p{{ $peringkat }}"></span>
                                Juara {{ $peringkat }}
                                @unless ($wajib) <small>(opsional)</small> @endunless
                            </label>
                            <select name="{{ $field }}" id="{{ $field }}"
                                    class="{{ $errors->has($field) ? 'invalid' : '' }}" @disabled(! $siap)>
                                <option value="">-- Pilih peserta --</option>
                                @foreach ($rekap as $r)
                                    <option value="{{ $r->id }}" @selected(old($field, $sekarang ?? ($saran[$peringkat] ?? null)) == $r->id)>
                                        {{ $r->nama_peserta }} ({{ $r->menang }} menang)
                                    </option>
                                @endforeach
                            </select>
                            @error($field) <div class="juara-error">{{ $message }}</div> @enderror
                        </div>
                    @endforeach

                    @unless ($siap)
                        <p class="juara-help">Form aktif setelah semua pertandingan turnamen selesai.</p>
                    @endunless

                    <div class="juara-actions">
                        <button type="submit" class="juara-btn" @disabled(! $siap)>Simpan juara</button>
                    </div>
                </form>

                @if ($sudah)
                    <form action="{{ route('penetapan-juara.destroy', $turnamen) }}" method="POST" style="margin-top: 10px;"
                          onsubmit="return confirm('Batalkan penetapan juara turnamen ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="juara-btn danger">Batalkan penetapan</button>
                    </form>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
