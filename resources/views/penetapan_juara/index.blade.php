@extends('layouts.app')

@section('title', 'Penetapan Juara - ARCHAMP')

@push('styles')
<style>
    .juara-wrapper { max-width: 1200px; }

    .juara-header { margin-bottom: 22px; }
    .juara-title { font-size: 24px; font-weight: 800; color: var(--navy); margin: 0; }
    .juara-subtitle { font-size: 13px; color: var(--muted); margin: 4px 0 0; max-width: 620px; line-height: 1.7; }

    .juara-alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 16px; }
    .juara-alert.ok { background: #DCFCE7; color: #15803D; }
    .juara-alert.err { background: #FEE4E2; color: #B42318; }

    /* Daftar turnamen */
    .juara-list { display: flex; flex-direction: column; gap: 12px; }

    .juara-row-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-left: 4px solid #CBD5E1;
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
    }
    .juara-row-card.ready { border-left-color: var(--gold); }
    .juara-row-card.done  { border-left-color: #15803D; }

    .juara-row-main { display: flex; flex-direction: column; gap: 5px; min-width: 240px; }
    .juara-row-badges { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .juara-row-title { font-size: 16px; font-weight: 800; color: var(--navy); margin: 0; }
    .juara-row-sub { font-size: 12px; color: var(--muted); font-weight: 600; }

    .juara-game-badge { background: #EEF3F9; color: var(--navy); font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 20px; }

    .juara-chip { font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; white-space: nowrap; }
    .juara-chip.none  { background: #EDF0F5; color: #66758A; }
    .juara-chip.wait  { background: #FFF5DE; color: #8A5E0A; }
    .juara-chip.ready { background: #E3ECF8; color: var(--navy); }
    .juara-chip.done  { background: #DCFCE7; color: #15803D; }

    .juara-row-right { display: flex; align-items: center; flex-wrap: wrap; gap: 16px; }

    .juara-match-stat { min-width: 170px; font-size: 12px; font-weight: 700; color: #4A5A70; }
    .juara-bar { height: 5px; background: #EDF2F8; border-radius: 6px; margin-top: 6px; overflow: hidden; }
    .juara-bar span { display: block; height: 100%; background: var(--gold); }
    .juara-bar.full span { background: #15803D; }

    .juara-action-btn {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 9px 16px; border-radius: 9px; font-size: 13px; font-weight: 700;
        text-decoration: none; white-space: nowrap;
        background: var(--navy); color: #fff; border: 1px solid var(--navy);
    }
    .juara-action-btn:hover { background: var(--navy-dark); color: var(--gold); }
    .juara-action-btn.ghost { background: var(--white); color: var(--navy); border-color: var(--border); }
    .juara-action-btn.ghost:hover { border-color: var(--navy); background: #F8FAFC; color: var(--navy); }

    .empty-juara { background: var(--white); border: 1px dashed #CBD5E1; border-radius: 12px; padding: 38px 20px; text-align: center; color: var(--muted); font-size: 14px; }

    @media (max-width: 768px) {
        .juara-row-card { align-items: stretch; }
        .juara-row-right { justify-content: space-between; }
    }
</style>
@endpush

@section('content')
<div class="juara-wrapper">

    <div class="juara-header">
        <h1 class="juara-title">Penetapan Juara</h1>
        <p class="juara-subtitle">
            Juara dapat ditetapkan setelah semua pertandingan pada turnamen selesai.
            Utamakan turnamen yang berstatus <strong>Siap ditetapkan</strong>.
        </p>
    </div>

    @if (session('success'))
        <div class="juara-alert ok">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="juara-alert err">{{ session('error') }}</div>
    @endif

    <div class="juara-list">
        @forelse ($turnamen as $item)
            @php
                $total   = (int) ($item->jadwal_pertandingan_count ?? 0);
                $selesai = (int) ($item->jadwal_selesai_count ?? 0);
                $persen  = $total > 0 ? round($selesai / $total * 100) : 0;
                $sudah   = ($item->penetapan_juara_count ?? 0) > 0;
                $siap    = $total > 0 && $selesai === $total;

                if ($sudah) {
                    [$kelas, $teks] = ['done', 'Juara ditetapkan'];
                } elseif ($siap) {
                    [$kelas, $teks] = ['ready', 'Siap ditetapkan'];
                } elseif ($total === 0) {
                    [$kelas, $teks] = ['none', 'Belum ada jadwal'];
                } else {
                    [$kelas, $teks] = ['wait', 'Pertandingan berjalan'];
                }
            @endphp

            <div class="juara-row-card {{ $sudah ? 'done' : ($siap ? 'ready' : '') }}">
                <div class="juara-row-main">
                    <div class="juara-row-badges">
                        <span class="juara-game-badge">{{ $item->kategoriKompetisi->game->nama_game ?? 'Umum' }}</span>
                        <span class="juara-chip {{ $kelas }}">{{ $teks }}</span>
                    </div>

                    <h3 class="juara-row-title">{{ $item->nama_turnamen }}</h3>

                    <div class="juara-row-sub">
                        {{ $item->kategoriKompetisi->nama_kategori ?? 'Kategori Kompetisi' }}
                    </div>
                </div>

                <div class="juara-row-right">
                    <div class="juara-match-stat">
                        @if ($total > 0)
                            {{ $selesai }} / {{ $total }} pertandingan selesai
                            <div class="juara-bar {{ $siap ? 'full' : '' }}"><span style="width: {{ $persen }}%"></span></div>
                        @else
                            <span style="color: var(--muted);">Belum ada pertandingan</span>
                        @endif
                    </div>

                    <a href="{{ route('penetapan-juara.show', $item) }}"
                       class="juara-action-btn {{ $siap && ! $sudah ? '' : 'ghost' }}">
                        {{ $sudah ? 'Lihat juara' : ($siap ? 'Tetapkan juara' : 'Lihat detail') }}
                    </a>
                </div>
            </div>
        @empty
            <div class="empty-juara">Belum ada turnamen.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $turnamen->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
