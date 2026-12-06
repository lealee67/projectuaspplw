@extends('layouts.app')

@section('title', 'Jadwal Pertandingan - ARCHAMP')

@push('styles')
<style>
    .jdw-wrapper {
        max-width: 1200px;
    }

    .jdw-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 22px;
    }

    .jdw-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        color: #C18A1D;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .jdw-title {
        font-size: 24px;
        font-weight: 800;
        color: var(--navy);
        margin: 0;
    }

    .jdw-subtitle {
        font-size: 13px;
        color: var(--muted);
        margin-top: 4px;
        margin-bottom: 0;
    }

    .jdw-filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 24px;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 14px 16px;
    }

    .jdw-select,
    .jdw-input {
        padding: 9px 13px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        background: #F9FBFD;
        color: var(--text);
    }

    .jdw-input {
        min-width: 210px;
        flex: 1;
    }

    .jdw-btn {
        background: var(--navy);
        color: var(--white);
        border: none;
        border-radius: 8px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .jdw-btn:hover {
        background: var(--navy-dark);
        color: var(--gold);
    }

    .jdw-btn-reset {
        background: #EEF2F7;
        color: var(--navy);
        border-radius: 8px;
        padding: 9px 14px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
    }

    .jdw-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .jdw-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 22px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: 0.2s;
    }

    .jdw-card:hover {
        transform: translateY(-3px);
        border-color: var(--gold);
        box-shadow: 0 10px 24px rgba(23, 54, 93, 0.06);
    }

    .jdw-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
    }

    .jdw-game-badge {
        background: #EEF3F9;
        color: var(--navy);
        font-size: 11px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .jdw-status {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
        background: #FFF5DE;
        color: #B47B0E;
    }

    .jdw-status.selesai {
        background: #E6F7ED;
        color: #157347;
    }

    .jdw-status.berlangsung {
        background: #E8F1FC;
        color: var(--navy);
    }

    .jdw-tournament {
        font-size: 16px;
        font-weight: 800;
        color: var(--navy);
        margin-bottom: 4px;
        line-height: 1.4;
    }

    .jdw-category {
        font-size: 12px;
        color: var(--muted);
        font-weight: 600;
        margin-bottom: 14px;
    }

    .matchup-box {
        background: #F8FAFC;
        border: 1px solid #E8EEF5;
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 14px;
        text-align: center;
    }

    .matchup-label {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #C18A1D;
        margin-bottom: 4px;
    }

    .matchup-title {
        font-size: 14px;
        font-weight: 800;
        color: var(--navy);
    }

    .jdw-meta {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 7px;
        font-size: 12px;
        color: #4A5A70;
        font-weight: 600;
    }

    .jdw-meta li {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .jdw-meta i {
        width: 14px;
        height: 14px;
        color: #C18A1D;
        flex-shrink: 0;
    }

    .empty-jdw {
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
        .jdw-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .jdw-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="jdw-wrapper">
    <div class="jdw-header">
        <div>
            <div class="jdw-label">Jadwal Pertandingan</div>
            <h1 class="jdw-title">Jadwal Pertandingan</h1>
            <p class="jdw-subtitle">Cek waktu tanding, babak/ronde, dan status pertandingan turnamen yang sedang berjalan.</p>
        </div>
    </div>

    <form action="{{ route('peserta.jadwal.index') }}" method="GET" class="jdw-filter-form">
        <select name="turnamen_id" class="jdw-select">
            <option value="">Semua Turnamen</option>
            @foreach ($tournaments as $t)
                <option value="{{ $t->id }}" {{ request('turnamen_id') == $t->id ? 'selected' : '' }}>
                    {{ $t->nama_turnamen }}
                </option>
            @endforeach
        </select>

        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama turnamen..." class="jdw-input">

        <button type="submit" class="jdw-btn">Filter</button>
        @if (request()->hasAny(['turnamen_id', 'search']))
            <a href="{{ route('peserta.jadwal.index') }}" class="jdw-btn-reset">Reset</a>
        @endif
    </form>

    <div class="jdw-grid">
        @forelse ($schedules as $jadwal)
            @php
                $rawStatus = strtolower((string) ($jadwal->status ?? 'terjadwal'));
                $statusClass = match ($rawStatus) {
                    'selesai', 'completed' => 'selesai',
                    'berlangsung', 'ongoing' => 'berlangsung',
                    default => '',
                };

                // Sesuaikan nama kolom tanggal/waktu/babak dengan migrasi JadwalPertandingan kamu
                $tanggalMatch = $jadwal->tanggal_pertandingan ?? $jadwal->tanggal ?? $jadwal->jadwal ?? null;
                $waktuMatch   = $jadwal->jam_pertandingan ?? $jadwal->waktu ?? null;
                $babakMatch   = $jadwal->babak ?? $jadwal->ronde ?? $jadwal->stage ?? 'Pertandingan';
            @endphp

            <div class="jdw-card">
                <div>
                    <div class="jdw-top">
                        <span class="jdw-game-badge">
                            {{ $jadwal->turnamen->kategoriKompetisi->game->nama_game ?? 'Esports' }}
                        </span>
                        <span class="jdw-status {{ $statusClass }}">
                            {{ ucfirst($jadwal->status ?? 'Terjadwal') }}
                        </span>
                    </div>

                    <div class="jdw-tournament">
                        {{ $jadwal->turnamen->nama_turnamen ?? '-' }}
                    </div>
                    <div class="jdw-category">
                        {{ $jadwal->turnamen->kategoriKompetisi->nama_kategori ?? '-' }}
                    </div>

                    <div class="matchup-box">
                        <div class="matchup-label">{{ $babakMatch }}</div>
                        <div class="matchup-title">
                            {{ $jadwal->judul_pertandingan ?? $jadwal->nama_pertandingan ?? ('Match #' . $jadwal->id) }}
                        </div>
                    </div>
                </div>

                <ul class="jdw-meta">
                    @if ($tanggalMatch)
                        <li>
                            <i data-lucide="calendar"></i>
                            <span>
                                Tanggal:
                                <strong>
                                    {{ $tanggalMatch instanceof \Carbon\CarbonInterface
                                        ? $tanggalMatch->translatedFormat('d M Y')
                                        : \Carbon\Carbon::parse($tanggalMatch)->translatedFormat('d M Y') }}
                                </strong>
                            </span>
                        </li>
                    @endif

                    @if ($waktuMatch)
                        <li>
                            <i data-lucide="clock"></i>
                            <span>Waktu: <strong>{{ $waktuMatch }}</strong></span>
                        </li>
                    @endif

                    @if (!empty($jadwal->lokasi) || !empty($jadwal->venue) || !empty($jadwal->room))
                        <li>
                            <i data-lucide="map-pin"></i>
                            <span>Tempat / Room: <strong>{{ $jadwal->lokasi ?? $jadwal->venue ?? $jadwal->room }}</strong></span>
                        </li>
                    @endif
                </ul>
            </div>
        @empty
            <div class="empty-jdw">
                Belum ada jadwal pertandingan yang tersedia saat ini.
            </div>
        @endforelse
    </div>

    @if (method_exists($schedules, 'links'))
        <div class="pagination-wrap">
            {{ $schedules->links() }}
        </div>
    @endif
</div>
@endsection
