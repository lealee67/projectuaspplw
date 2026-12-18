
@extends('layouts.app')

@section('title', 'Hasil Pertandingan - ARCHAMP')

@push('styles')
<style>
    .hsl-wrapper {
        max-width: 1200px;
    }

    .hsl-header {
        margin-bottom: 22px;
    }

    .hsl-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        color: #C18A1D;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .hsl-title {
        font-size: 24px;
        font-weight: 800;
        color: var(--navy);
        margin: 0;
    }

    .hsl-subtitle {
        font-size: 13px;
        color: var(--muted);
        margin-top: 4px;
        margin-bottom: 0;
    }

    .hsl-filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 24px;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 14px 16px;
    }

    .hsl-select,
    .hsl-input {
        padding: 9px 13px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        background: #F9FBFD;
        color: var(--text);
    }

    .hsl-input {
        min-width: 210px;
        flex: 1;
    }

    .hsl-btn {
        background: var(--navy);
        color: var(--white);
        border: none;
        border-radius: 8px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .hsl-btn:hover {
        background: var(--navy-dark);
        color: var(--gold);
    }

    .hsl-btn-reset {
        background: #EEF2F7;
        color: var(--navy);
        border-radius: 8px;
        padding: 9px 14px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
    }

    .hsl-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .hsl-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-top: 4px solid var(--navy);
        border-radius: 14px;
        padding: 22px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: 0.2s;
    }

    .hsl-card:hover {
        transform: translateY(-3px);
        border-top-color: var(--gold);
        border-color: var(--gold);
        box-shadow: 0 10px 24px rgba(23, 54, 93, 0.06);
    }

    .hsl-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
    }

    .hsl-game-badge {
        background: #EEF3F9;
        color: var(--navy);
        font-size: 11px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .hsl-done-badge {
        background: #E6F7ED;
        color: #157347;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .hsl-tournament {
        font-size: 16px;
        font-weight: 800;
        color: var(--navy);
        margin-bottom: 4px;
        line-height: 1.4;
    }

    .hsl-category {
        font-size: 12px;
        color: var(--muted);
        font-weight: 600;
        margin-bottom: 14px;
    }

    .winner-box {
        background: #FFF9EC;
        border: 1px solid #F7DF9E;
        border-radius: 10px;
        padding: 13px 14px;
        margin-bottom: 12px;
    }

    .winner-label {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.3px;
        text-transform: uppercase;
        color: #B47B0E;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .winner-name {
        font-size: 15px;
        font-weight: 800;
        color: var(--navy);
    }

    .matchup-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    background: #F8FAFC;
    border: 1px solid #E8EEF5;
    border-radius: 10px;
    padding: 15px 12px;
    margin-bottom: 12px;
}

.match-team {
    flex: 1;
    min-width: 0;
    text-align: center;
}

.match-team-name {
    color: var(--navy);
    font-size: 13px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.match-team-score {
    display: block;
    color: var(--navy);
    font-size: 23px;
    font-weight: 800;
    margin-top: 5px;
}

.match-vs {
    color: #C18A1D;
    font-size: 12px;
    font-weight: 900;
    flex-shrink: 0;
}

@media (max-width: 400px) {
    .matchup-box {
        padding: 12px 8px;
        gap: 6px;
    }

    .match-team-name {
        font-size: 11px;
    }

    .match-team-score {
        font-size: 20px;
    }
}

    .score-board {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #F8FAFC;
        border: 1px solid #E8EEF5;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 12px;
        font-weight: 700;
        color: var(--navy);
    }

    .score-val {
        background: var(--navy);
        color: var(--gold);
        padding: 3px 10px;
        border-radius: 7px;
        font-weight: 800;
    }

    .empty-hsl {
        grid-column: 1 / -1;
        background: var(--white);
        border: 1px dashed #CBD5E1;
        border-radius: 14px;
        padding: 44px 20px;
        text-align: center;
        color: var(--muted);
        font-size: 14px;
    }

    .pagination-wrap {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
    }

    @media (max-width: 992px) {
        .hsl-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .hsl-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="hsl-wrapper">
    <div class="hsl-header">
        <div class="hsl-label">Rekap Pertandingan</div>
        <h1 class="hsl-title">Hasil Pertandingan</h1>
        <p class="hsl-subtitle">
            Lihat rekap pemenang dan skor akhir pertandingan yang sudah selesai.
        </p>
    </div>

    <form action="{{ route('peserta.hasil.index') }}" method="GET"
        class="hsl-filter-form">

        <select name="turnamen_id" class="hsl-select">
            <option value="">Semua Turnamen</option>

            @foreach ($tournaments as $t)
                <option value="{{ $t->id }}"
                    {{ request('turnamen_id') == $t->id ? 'selected' : '' }}>
                    {{ $t->nama_turnamen }}
                </option>
            @endforeach
        </select>

        <input type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama tim pemenang atau turnamen..."
            class="hsl-input">

        <button type="submit" class="hsl-btn">Filter</button>

        @if (request()->hasAny(['turnamen_id', 'search']))
            <a href="{{ route('peserta.hasil.index') }}"
                class="hsl-btn-reset">Reset</a>
        @endif
    </form>

    <div class="hsl-grid">
        @forelse ($results as $hasil)

            @php
                $turnamen = $hasil->turnamen ?? ($hasil->jadwalPertandingan->turnamen ?? null);
                $kategori = $turnamen->kategoriKompetisi ?? null;
                $game = $kategori->game ?? null;
                $peserta1 = $hasil->jadwalPertandingan?->peserta1;
                $peserta2 = $hasil->jadwalPertandingan?->peserta2;
                $namaPeserta1 = $peserta1?->nama_tim
                    ?? $peserta1?->detailPendaftaran?->first()?->nama_anggota
                    ?? 'Peserta 1';

                $namaPeserta2 = $peserta2?->nama_tim
                    ?? $peserta2?->detailPendaftaran?->first()?->nama_anggota
                    ?? 'Peserta 2';

                $pemenangObj = $hasil->pemenang;

                $namaPemenang = $pemenangObj->nama_tim
                    ?? ($pemenangObj?->detailPendaftaran?->first()?->nama_anggota)
                    ?? 'Belum Ditentukan';

                $skor1 = $hasil->skor_peserta_1 ?? 0;
                $skor2 = $hasil->skor_peserta_2 ?? 0;
            @endphp

            <div class="hsl-card">
                <div>
                    <div class="hsl-top">
                        <span class="hsl-game-badge">
                            {{ $game->nama_game ?? 'Esports' }}
                        </span>

                        <span class="hsl-done-badge">Selesai</span>
                    </div>

                    <div class="hsl-tournament">
                        {{ $turnamen->nama_turnamen ?? 'Pertandingan' }}
                    </div>

                    <div class="hsl-category">
                        {{ $kategori->nama_kategori ?? '-' }}
                    </div>

                    <div class="winner-box">
                        <div class="winner-label">
                            <i data-lucide="trophy"
                                style="width: 12px; height: 12px;"></i>
                            <span>Pemenang</span>
                        </div>

                        <div class="winner-name">
                            {{ $namaPemenang }}
                        </div>
                    </div>
                </div>

                <div class="matchup-box">
                    <div class="match-team">
                        <div class="match-team-name">
                            {{ $namaPeserta1 }}
                        </div>
                        <span class="match-team-score">{{ $skor1 }}</span>
                    </div>

    <div class="match-vs">VS</div>

    <div class="match-team">
        <div class="match-team-name">
            {{ $namaPeserta2 }}
        </div>
        <span class="match-team-score">{{ $skor2 }}</span>
    </div>
</div>
            </div>

        @empty
            <div class="empty-hsl">
                Belum ada hasil pertandingan yang dipublikasikan.
            </div>
        @endforelse
    </div>

    @if (method_exists($results, 'links'))
        <div class="pagination-wrap">
            {{ $results->links() }}
        </div>
    @endif
</div>
@endsection
