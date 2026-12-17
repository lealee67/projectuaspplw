@extends('layouts.app')

@section('title', 'Kategori Kompetisi - ARCHAMP')

@push('styles')
<style>
    .kat-wrapper {
        max-width: 1200px;
    }

    .kat-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 22px;
    }

    .kat-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        color: #C18A1D;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .kat-title {
        font-size: 24px;
        font-weight: 800;
        color: var(--navy);
        margin: 0;
    }

    .kat-subtitle {
        font-size: 13px;
        color: var(--muted);
        margin-top: 4px;
        margin-bottom: 0;
    }

    .kat-search {
        display: flex;
        gap: 8px;
    }

    .kat-input {
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: 9px;
        background: var(--white);
        font-size: 13px;
        min-width: 220px;
    }

    .kat-btn-search {
        background: var(--navy);
        color: white;
        border: none;
        border-radius: 9px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .kat-btn-search:hover {
        background: var(--navy-dark);
    }

    /* FILTER PILLS PER GAME */
    .game-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
    }

    .filter-pill {
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        background: var(--white);
        border: 1px solid var(--border);
        color: var(--text);
        transition: 0.2s;
    }

    .filter-pill:hover {
        border-color: var(--navy);
        color: var(--navy);
    }

    .filter-pill.active {
        background: var(--navy);
        border-color: var(--navy);
        color: var(--gold);
    }

    /* GRID KATEGORI */
    .kat-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .kat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-top: 4px solid var(--gold);
        border-radius: 14px;
        padding: 22px 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: 0.2s;
    }

    .kat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(23, 54, 93, 0.07);
        border-color: var(--gold);
    }

    .kat-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .kat-game-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #EEF3F9;
        color: var(--navy);
        font-size: 11px;
        font-weight: 800;
        padding: 5px 11px;
        border-radius: 20px;
    }

    .kat-count-badge {
        font-size: 11px;
        font-weight: 700;
        color: #C18A1D;
        background: #FFF5DE;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .kat-card h3 {
        font-size: 18px;
        font-weight: 800;
        color: var(--navy);
        margin-bottom: 8px;
    }

    .kat-desc {
        font-size: 13px;
        color: var(--muted);
        line-height: 1.65;
        margin-bottom: 18px;
    }

    .kat-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 14px;
        margin-bottom: 16px;
        border-top: 1px solid #F0F3F8;
        font-size: 12px;
        color: #4A5A70;
        font-weight: 600;
    }

    .kat-meta span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .kat-action-btn {
        display: block;
        text-align: center;
        background: var(--navy);
        color: white;
        padding: 10px 14px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        transition: 0.2s;
    }

    .kat-action-btn:hover {
        background: var(--navy-dark);
        color: var(--gold);
    }

    .empty-kat {
        grid-column: 1 / -1;
        background: var(--white);
        border: 1px dashed #CBD5E1;
        border-radius: 14px;
        padding: 42px 20px;
        text-align: center;
        color: var(--muted);
        font-size: 14px;
    }

    @media (max-width: 992px) {
        .kat-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .kat-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="kat-wrapper">
    <div class="kat-header">
        <div>
            <div class="kat-label">Format Pertandingan</div>
            <h1 class="kat-title">Kategori Kompetisi</h1>
            <p class="kat-subtitle">Lihat format pertandingan dan jumlah anggota per tim untuk setiap cabang game.</p>
        </div>

        <form action="{{ route('peserta.kategori.index') }}" method="GET" class="kat-search">
            @if (request('game_id'))
                <input type="hidden" name="game_id" value="{{ request('game_id') }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori (misal: 5v5)..." class="kat-input">
            <button type="submit" class="kat-btn-search">Cari</button>
        </form>
    </div>

    {{-- FILTER BERDASARKAN GAME --}}
    <div class="game-filter-bar">
        <a href="{{ route('peserta.kategori.index') }}"
           class="filter-pill {{ !request('game_id') ? 'active' : '' }}">
            Semua Game
        </a>

        @foreach ($games as $game)
            <a href="{{ route('peserta.kategori.index', ['game_id' => $game->id]) }}"
               class="filter-pill {{ request('game_id') == $game->id ? 'active' : '' }}">
                {{ $game->nama_game }}
            </a>
        @endforeach
    </div>

    {{-- DAFTAR KATEGORI --}}
    <div class="kat-grid">
        @forelse ($categories as $category)
            <div class="kat-card">
                <div>
                    <div class="kat-card-top">
                        <span class="kat-game-badge">
                            <i data-lucide="gamepad-2" style="width: 13px; height: 13px;"></i>
                            {{ $category->game->nama_game ?? 'Umum' }}
                        </span>

                        @if (isset($category->turnamen_count))
                            <span class="kat-count-badge">
                                {{ $category->turnamen_count }} Turnamen
                            </span>
                        @endif
                    </div>

                    <h3>{{ $category->nama_kategori }}</h3>

                    <p class="kat-desc">
                        {{ $category->deskripsi ?? 'Kategori kompetisi resmi untuk cabang game ' . ($category->game->nama_game ?? 'e-sports') . '.' }}
                    </p>
                </div>

                <div>
                    {{-- Tampilkan info jumlah anggota jika kolomnya ada di tabel kategori_kompetisi --}}
                    @if (!empty($category->jumlah_anggota) || !empty($category->min_anggota) || !empty($category->maks_anggota))
                        <div class="kat-meta">
                            <span>
                                <i data-lucide="users" style="width: 14px; height: 14px; color: #C18A1D;"></i>
                                @if (!empty($category->min_anggota) && !empty($category->maks_anggota))
                                    {{ $category->min_anggota }} - {{ $category->maks_anggota }} Pemain / Tim
                                @else
                                    {{ $category->jumlah_anggota }} Pemain / Tim
                                @endif
                            </span>
                        </div>
                    @endif

                    <a href="{{ route('kompetisi.index', ['kategori' => $category->id]) }}" class="kat-action-btn">
                        Lihat Turnamen Kategori Ini →
                    </a>
                </div>
            </div>
        @empty
            <div class="empty-kat">
                Tidak ada kategori kompetisi yang ditemukan.
            </div>
        @endforelse
    </div>
</div>
@endsection
