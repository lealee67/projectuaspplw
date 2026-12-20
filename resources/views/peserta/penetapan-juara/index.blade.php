@extends('layouts.app')

@section('title', 'Hasil & Daftar Juara - ARCHAMP')

@push('styles')
<style>
    .juara-wrapper {
        max-width: 1200px;
    }

    .juara-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 22px;
    }

    .juara-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        color: #C18A1D;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .juara-title {
        font-size: 24px;
        font-weight: 800;
        color: var(--navy);
        margin: 0;
    }

    .juara-subtitle {
        font-size: 13px;
        color: var(--muted);
        margin-top: 4px;
        margin-bottom: 0;
    }

    .juara-btn-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--white);
        color: var(--navy);
        border: 1px solid var(--border);
        border-radius: 9px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.2s;
    }

    .juara-btn-back:hover {
        border-color: var(--navy);
        background: #F8FAFC;
        color: var(--navy);
    }

    /* SUSUNAN KE BAWAH */
    .juara-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .juara-row-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-left: 4px solid var(--gold);
        border-radius: 14px;
        padding: 18px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        transition: 0.2s;
    }

    .juara-row-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(23, 54, 93, 0.07);
        border-color: var(--gold);
    }

    .juara-row-main {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 240px;
    }

    .juara-row-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .juara-game-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #EEF3F9;
        color: var(--navy);
        font-size: 11px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .juara-status-done {
        font-size: 11px;
        font-weight: 700;
        color: #15803D;
        background: #DCFCE7;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .juara-status-pending {
        font-size: 11px;
        font-weight: 700;
        color: #C18A1D;
        background: #FFF5DE;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .juara-row-title {
        font-size: 17px;
        font-weight: 800;
        color: var(--navy);
        margin: 0;
    }

    .juara-row-sub {
        font-size: 12px;
        color: var(--muted);
        font-weight: 600;
    }

    .juara-row-right {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
    }

    .juara-match-stat {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #4A5A70;
        background: #F8FAFC;
        border: 1px solid #EEF3F9;
        padding: 7px 12px;
        border-radius: 9px;
    }

    .juara-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--navy);
        color: white;
        padding: 10px 16px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.2s;
        white-space: nowrap;
    }

    .juara-action-btn:hover {
        background: var(--navy-dark);
        color: var(--gold);
    }

    .empty-juara {
        background: var(--white);
        border: 1px dashed #CBD5E1;
        border-radius: 14px;
        padding: 42px 20px;
        text-align: center;
        color: var(--muted);
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .juara-row-card {
            align-items: stretch;
        }

        .juara-row-right {
            justify-content: space-between;
        }
    }
</style>
@endpush

@section('content')
<div class="juara-wrapper">
    <div class="juara-header">
        <div>
            <div class="juara-label">Hasil Turnamen</div>
            <h1 class="juara-title">Hasil &amp; Daftar Juara</h1>
            <p class="juara-subtitle">Cek progres pertandingan dan buka daftar juara resmi tiap turnamen.</p>
        </div>

        <a href="{{ route('peserta.dashboard') }}" class="juara-btn-back">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    <div class="juara-list">
        @forelse ($turnamen as $item)
            @php
                $namaTurnamen = $item->nama_turnamen ?? $item->nama ?? 'Turnamen #' . $item->id;
                $selesai = (int) ($item->jadwal_selesai_count ?? 0);
                $totalMatch = (int) ($item->jadwal_pertandingan_count ?? 0);
                $isDone = ($item->penetapan_juara_count ?? 0) > 0;
            @endphp

            <div class="juara-row-card">
                <div class="juara-row-main">
                    <div class="juara-row-badges">
                        <span class="juara-game-badge">
                            <i data-lucide="gamepad-2" style="width: 13px; height: 13px;"></i>
                            {{ $item->kategoriKompetisi->game->nama_game ?? 'Umum' }}
                        </span>

                        @if ($isDone)
                            <span class="juara-status-done">Sudah Ditetapkan</span>
                        @else
                            <span class="juara-status-pending">Belum Ditetapkan</span>
                        @endif
                    </div>

                    <h3 class="juara-row-title">{{ $namaTurnamen }}</h3>

                    <div class="juara-row-sub">
                        {{ $item->kategoriKompetisi->nama_kategori ?? 'Kategori Kompetisi' }}
                    </div>
                </div>

                <div class="juara-row-right">
                    <div class="juara-match-stat">
                        <i data-lucide="swords" style="width: 14px; height: 14px; color: #C18A1D;"></i>
                        <span>{{ $selesai }} / {{ $totalMatch }} Pertandingan Selesai</span>
                    </div>

                    <a href="{{ route('peserta.penetapan-juara.show', $item) }}" class="juara-action-btn">
                        Lihat Hasil Juara &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="empty-juara">
                Belum ada data turnamen yang tersedia.
            </div>
        @endforelse
    </div>

    @if (method_exists($turnamen, 'links'))
        <div class="mt-4">
            {{ $turnamen->links() }}
        </div>
    @endif
</div>
@endsection
