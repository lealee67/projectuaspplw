@extends('layouts.app')

@section('title', 'Laporan Rekapitulasi Peserta - ARCHAMP')

@push('styles')
<style>
    .plap-wrapper {
        max-width: 1200px;
    }

    .plap-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 22px;
    }

    .plap-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        color: #C18A1D;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .plap-title {
        font-size: 24px;
        font-weight: 800;
        color: var(--navy);
        margin: 0;
    }

    .plap-subtitle {
        font-size: 13px;
        color: var(--muted);
        margin-top: 4px;
        margin-bottom: 0;
    }

    .plap-btn-back {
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

    .plap-btn-back:hover {
        border-color: var(--navy);
        background: #F8FAFC;
        color: var(--navy);
    }

    /* FILTER TURNAMEN */
    .plap-filter-box {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 22px;
    }

    .plap-filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .plap-select {
        flex: 1;
        min-width: 220px;
        padding: 9px 13px;
        border: 1px solid var(--border);
        border-radius: 9px;
        background: var(--white);
        font-size: 13px;
        color: var(--text);
        font-weight: 600;
    }

    .plap-btn-primary {
        background: var(--navy);
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }

    .plap-btn-primary:hover {
        background: var(--navy-dark);
        color: var(--gold);
    }

    .plap-btn-reset {
        background: #F8FAFC;
        color: var(--navy);
        border: 1px solid var(--border);
        border-radius: 9px;
        padding: 9px 14px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    /* SECTION BLOCK */
    .plap-section {
        background: var(--white);
        border: 1px solid var(--border);
        border-top: 4px solid var(--gold);
        border-radius: 14px;
        padding: 22px 24px;
        margin-bottom: 22px;
    }

    .plap-section-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 16px;
    }

    .plap-section-title {
        font-size: 17px;
        font-weight: 800;
        color: var(--navy);
        margin: 0;
    }

    /* LIST KE BAWAH */
    .plap-stack {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .plap-item-card {
        border: 1px solid var(--border);
        border-left: 4px solid var(--gold);
        border-radius: 12px;
        padding: 16px 18px;
        background: #FAFCFF;
        transition: 0.2s;
    }

    .plap-item-card:hover {
        border-color: var(--gold);
        box-shadow: 0 8px 20px rgba(23, 54, 93, 0.06);
    }

    .plap-item-card.is-winner {
        background: #F4FDF7;
        border-color: #86EFAC;
        border-left-color: #15803D;
    }

    .plap-item-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
    }

    .plap-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 6px;
    }

    .plap-badge-navy {
        background: #EEF3F9;
        color: var(--navy);
        font-size: 11px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .plap-badge-gold {
        background: #FFF5DE;
        color: #9A6B12;
        border: 1px solid #FDE68A;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .plap-badge-green {
        background: #DCFCE7;
        color: #15803D;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .plap-item-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--navy);
        margin: 0;
    }

    .plap-item-sub {
        font-size: 12px;
        color: var(--muted);
        font-weight: 600;
        margin-top: 2px;
    }

    .plap-stats-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #4A5A70;
    }

    .plap-stat-pill {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 5px 11px;
    }

    .plap-empty {
        border: 1px dashed #CBD5E1;
        border-radius: 12px;
        padding: 28px 18px;
        text-align: center;
        color: var(--muted);
        font-size: 13px;
    }
</style>
@endpush

@section('content')
<div class="plap-wrapper">
    <div class="plap-header">
        <div>
            <div class="plap-label">Rekapitulasi Peserta</div>
            <h1 class="plap-title">Laporan Rekapitulasi Saya</h1>
            <p class="plap-subtitle">Ringkasan pendaftaran, hasil pertandingan yang diikuti, dan daftar juara turnamen.</p>
        </div>

        <a href="{{ route('peserta.dashboard') }}" class="plap-btn-back">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    {{-- FILTER TURNAMEN --}}
    <div class="plap-filter-box">
        <form action="{{ route('peserta.laporan.index') }}" method="GET" class="plap-filter-form">
            <select name="turnamen_id" class="plap-select">
                <option value="">Semua Turnamen</option>
                @foreach ($daftarTurnamen as $t)
                    <option value="{{ $t->id }}" {{ (int) $turnamenId === (int) $t->id ? 'selected' : '' }}>
                        {{ $t->nama_turnamen }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="plap-btn-primary">Terapkan Filter</button>

            @if (!empty($turnamenId))
                <a href="{{ route('peserta.laporan.index') }}" class="plap-btn-reset">Reset</a>
            @endif
        </form>
    </div>

    {{-- 1. REKAP KEIKUTSERTAAN PESERTA (TERSUSUN KE BAWAH) --}}
    <div class="plap-section">
        <div class="plap-section-head">
            <h2 class="plap-section-title">Rekap Pendaftaran &amp; Statistik Saya</h2>
            <span class="plap-label" style="margin-bottom: 0;">Keikutsertaan</span>
        </div>

        <div class="plap-stack">
            @forelse ($pendaftaranSaya as $row)
                @php
                    $hasRank = !empty($row->peringkat);
                    $isAccepted = ($row->status_pendaftaran ?? '') === 'terdaftar';
                @endphp

                <div class="plap-item-card {{ $hasRank ? 'is-winner' : '' }}">
                    <div class="plap-item-top">
                        <div>
                            <div class="plap-badges">
                                <span class="plap-badge-navy">{{ $row->nama_game }}</span>
                                <span class="{{ $isAccepted ? 'plap-badge-green' : 'plap-badge-gold' }}">
                                    Status: {{ ucfirst($row->status_pendaftaran) }}
                                </span>
                                @if ($hasRank)
                                    <span class="plap-badge-gold">Juara {{ $row->peringkat }}</span>
                                @endif
                            </div>

                            <h3 class="plap-item-title">{{ $row->nama_peserta }}</h3>
                            <div class="plap-item-sub">
                                {{ $row->nama_turnamen }} &bull; {{ $row->nama_kategori }}
                            </div>
                        </div>
                    </div>

                    <div class="plap-stats-row">
                        <span class="plap-stat-pill">Main: <strong>{{ $row->main }}</strong></span>
                        <span class="plap-stat-pill">Menang: <strong style="color: #15803D;">{{ $row->menang }}</strong></span>
                        <span class="plap-stat-pill">Kalah: <strong>{{ $row->kalah }}</strong></span>
                    </div>
                </div>
            @empty
                <div class="plap-empty">
                    Belum ada data pendaftaran turnamen pada akun kamu.
                </div>
            @endforelse
        </div>
    </div>

    {{-- 2. HASIL PERTANDINGAN YANG DIIKUTI (TERSUSUN KE BAWAH) --}}
    <div class="plap-section">
        <div class="plap-section-head">
            <h2 class="plap-section-title">Hasil Pertandingan Diikuti</h2>
            <span class="plap-label" style="margin-bottom: 0;">Skor &amp; Pemenang</span>
        </div>

        <div class="plap-stack">
            @forelse ($hasilPertandinganSaya as $match)
                @php
                    $sayaMenang = in_array($match->pemenang_pendaftaran_id, $pendaftaranIdsSaya ?? []);
                @endphp

                <div class="plap-item-card {{ $sayaMenang ? 'is-winner' : '' }}">
                    <div class="plap-item-top">
                        <div>
                            <div class="plap-badges">
                                <span class="plap-badge-navy">{{ $match->nama_turnamen }}</span>
                                @if ($sayaMenang)
                                    <span class="plap-badge-green">Kamu Menang</span>
                                @endif
                            </div>

                            <h3 class="plap-item-title">
                                {{ $match->peserta_1 ?? 'Peserta 1' }}
                                <span style="color: #C18A1D;">({{ $match->skor_peserta_1 }} - {{ $match->skor_peserta_2 }})</span>
                                {{ $match->peserta_2 ?? 'Peserta 2' }}
                            </h3>
                            <div class="plap-item-sub">
                                Tanggal: {{ $match->tanggal_pertandingan ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="plap-stats-row">
                        <span class="plap-stat-pill">Pemenang: <strong>{{ $match->pemenang ?? '-' }}</strong></span>
                    </div>
                </div>
            @empty
                <div class="plap-empty">
                    Belum ada hasil pertandingan yang tercatat untuk pendaftaran kamu.
                </div>
            @endforelse
        </div>
    </div>

    {{-- 3. DAFTAR JUARA TURNAMEN (TERSUSUN KE BAWAH) --}}
    <div class="plap-section">
        <div class="plap-section-head">
            <h2 class="plap-section-title">Daftar Juara Turnamen</h2>
            <span class="plap-label" style="margin-bottom: 0;">Peringkat</span>
        </div>

        <div class="plap-stack">
            @forelse ($juara as $itemJuara)
                <div class="plap-item-card">
                    <div class="plap-item-top" style="margin-bottom: 0;">
                        <div>
                            <div class="plap-badges">
                                <span class="plap-badge-gold">Juara {{ $itemJuara->peringkat }}</span>
                                <span class="plap-badge-navy">{{ $itemJuara->nama_turnamen }}</span>
                            </div>
                            <h3 class="plap-item-title">{{ $itemJuara->nama_peserta }}</h3>
                        </div>
                    </div>
                </div>
            @empty
                <div class="plap-empty">
                    Belum ada penetapan juara yang dirilis.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
