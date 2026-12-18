@extends('layouts.app')

@section('title', 'Detail Hasil Juara - ARCHAMP')

@push('styles')
<style>
    .juara-detail-wrapper {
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

    /* BANNER SELAMAT */
    .juara-banner {
        background: var(--white);
        border: 1px solid #BBF7D0;
        border-left: 4px solid #15803D;
        border-radius: 14px;
        padding: 18px 22px;
        margin-bottom: 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .juara-banner-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--navy);
        margin: 0 0 4px;
    }

    .juara-banner-desc {
        font-size: 13px;
        color: var(--muted);
        margin: 0;
    }

    .juara-banner-badge {
        background: #DCFCE7;
        color: #15803D;
        font-size: 12px;
        font-weight: 800;
        padding: 6px 14px;
        border-radius: 20px;
    }

    /* SECTION BLOCK */
    .juara-section {
        background: var(--white);
        border: 1px solid var(--border);
        border-top: 4px solid var(--gold);
        border-radius: 14px;
        padding: 22px 24px;
        margin-bottom: 22px;
    }

    .juara-section-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 18px;
    }

    .juara-section-title {
        font-size: 17px;
        font-weight: 800;
        color: var(--navy);
        margin: 0;
    }

    /* DAFTAR PERINGKAT KE BAWAH */
    .podium-stack {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .podium-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        padding: 15px 18px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: #FAFCFF;
        transition: 0.2s;
    }

    .podium-row:hover {
        border-color: var(--gold);
        box-shadow: 0 8px 20px rgba(23, 54, 93, 0.06);
    }

    .podium-row.is-mine {
        background: #F4FDF7;
        border-color: #86EFAC;
    }

    .podium-left {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .rank-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 84px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 800;
    }

    .rank-1 {
        background: #FFF5DE;
        color: #C18A1D;
        border: 1px solid #FDE68A;
    }

    .rank-2 {
        background: #EEF3F9;
        color: var(--navy);
        border: 1px solid #CBD5E1;
    }

    .rank-3 {
        background: #FEF2F2;
        color: #B91C1C;
        border: 1px solid #FECACA;
    }

    .rank-other {
        background: #EEF3F9;
        color: var(--navy);
    }

    .team-name-text {
        font-size: 16px;
        font-weight: 800;
        color: var(--navy);
        margin: 0;
    }

    .mine-badge {
        display: inline-flex;
        align-items: center;
        background: #DCFCE7;
        color: #15803D;
        font-size: 11px;
        font-weight: 800;
        padding: 3px 9px;
        border-radius: 20px;
    }

    .podium-stats {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #4A5A70;
    }

    .stat-chip {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 5px 10px;
    }

    /* TABEL REKAP */
    .archamp-table-wrap {
        overflow-x: auto;
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    .archamp-table {
        width: 100%;
        border-collapse: collapse;
        background: var(--white);
        font-size: 13px;
    }

    .archamp-table thead th {
        background: #EEF3F9;
        color: var(--navy);
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 12px 16px;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    .archamp-table tbody td {
        padding: 13px 16px;
        border-bottom: 1px solid #F0F3F8;
        color: var(--text);
        font-weight: 600;
        vertical-align: middle;
    }

    .archamp-table tbody tr:last-child td {
        border-bottom: none;
    }

    .archamp-table tbody tr.row-mine td {
        background: #F4FDF7;
    }

    .empty-box {
        border: 1px dashed #CBD5E1;
        border-radius: 12px;
        padding: 32px 20px;
        text-align: center;
        color: var(--muted);
        font-size: 13px;
    }
</style>
@endpush

@section('content')
@php
    $namaTurnamen = $turnamen->nama_turnamen ?? $turnamen->nama ?? 'Turnamen #' . $turnamen->id;
    $pendaftaranSayaIds = $pendaftaranSayaIds ?? [];
    $rekapById = isset($rekap) ? $rekap->keyBy('id') : collect();
@endphp

<div class="juara-detail-wrapper">
    <div class="juara-header">
        <div>
            <div class="juara-label">Detail Penetapan Juara</div>
            <h1 class="juara-title">{{ $namaTurnamen }}</h1>
            <p class="juara-subtitle">
                {{ $turnamen->kategoriKompetisi->game->nama_game ?? 'Game' }}
                &bull;
                {{ $turnamen->kategoriKompetisi->nama_kategori ?? 'Kategori Kompetisi' }}
            </p>
        </div>

        <a href="{{ route('peserta.penetapan-juara.index') }}" class="juara-btn-back">
            &larr; Kembali ke Daftar Turnamen
        </a>
    </div>

    {{-- BANNER JIKA PESERTA LOGIN MASUK DAFTAR JUARA --}}
    @if (!empty($juaraSaya))
        <div class="juara-banner">
            <div>
                <h2 class="juara-banner-title">Selamat! Pendaftaran Kamu Meraih Juara {{ $juaraSaya->peringkat }}</h2>
                <p class="juara-banner-desc">
                    Tim / peserta kamu resmi tercatat sebagai pemenang pada turnamen ini.
                </p>
            </div>
            <span class="juara-banner-badge">Juara {{ $juaraSaya->peringkat }}</span>
        </div>
    @endif

    {{-- DAFTAR JUARA RESMI (TERSUSUN KE BAWAH) --}}
    <div class="juara-section">
        <div class="juara-section-head">
            <h2 class="juara-section-title">Daftar Juara Resmi</h2>
            <span class="juara-label" style="margin-bottom: 0;">Peringkat Turnamen</span>
        </div>

        @if ($juara->isEmpty())
            <div class="empty-box">
                Juara belum ditetapkan oleh panitia untuk turnamen ini.
            </div>
        @else
            <div class="podium-stack">
                @foreach ($juara->sortBy('peringkat') as $itemJuara)
                    @php
                        $peserta = $rekapById->get($itemJuara->pendaftaran_id);
                        $namaPeserta = $peserta->nama_peserta
                            ?? ($itemJuara->pendaftaran->nama_tim ?? 'Peserta');
                        $isMine = in_array($itemJuara->pendaftaran_id, $pendaftaranSayaIds);
                        $rankClass = match ((int) $itemJuara->peringkat) {
                            1 => 'rank-1',
                            2 => 'rank-2',
                            3 => 'rank-3',
                            default => 'rank-other',
                        };
                    @endphp

                    <div class="podium-row {{ $isMine ? 'is-mine' : '' }}">
                        <div class="podium-left">
                            <span class="rank-pill {{ $rankClass }}">
                                Juara {{ $itemJuara->peringkat }}
                            </span>
                            <h3 class="team-name-text">{{ $namaPeserta }}</h3>
                            @if ($isMine)
                                <span class="mine-badge">Tim Kamu</span>
                            @endif
                        </div>

                        @if ($peserta)
                            <div class="podium-stats">
                                <span class="stat-chip">Main: {{ $peserta->main }}</span>
                                <span class="stat-chip">Menang: {{ $peserta->menang }}</span>
                                <span class="stat-chip">Kalah: {{ $peserta->kalah }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- REKAP PERTANDINGAN PESERTA DITERIMA --}}
    <div class="juara-section">
        <div class="juara-section-head">
            <h2 class="juara-section-title">Rekap Pertandingan Peserta</h2>
            <span class="juara-label" style="margin-bottom: 0;">Statistik</span>
        </div>

        <div class="archamp-table-wrap">
            <table class="archamp-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Nama Tim / Peserta</th>
                        <th style="text-align: center;">Main</th>
                        <th style="text-align: center;">Menang</th>
                        <th style="text-align: center;">Kalah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekap as $i => $row)
                        @php
                            $isMine = in_array($row->id, $pendaftaranSayaIds);
                        @endphp
                        <tr class="{{ $isMine ? 'row-mine' : '' }}">
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <span style="color: var(--navy); font-weight: 800;">{{ $row->nama_peserta }}</span>
                                @if ($isMine)
                                    <span class="mine-badge" style="margin-left: 6px;">Kamu</span>
                                @endif
                            </td>
                            <td style="text-align: center;">{{ $row->main }}</td>
                            <td style="text-align: center; color: #15803D; font-weight: 800;">{{ $row->menang }}</td>
                            <td style="text-align: center;">{{ $row->kalah }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 28px; color: var(--muted);">
                                Belum ada data rekap pertandingan untuk turnamen ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
