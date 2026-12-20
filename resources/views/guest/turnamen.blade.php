
@extends('layouts.app')

@section('title', 'Daftar Turnamen - ARCHAMP')

@push('styles')
<style>
    .turnamen-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 25px 10px 60px;
    }

    .turnamen-header {
        margin-bottom: 35px;
    }

    .turnamen-header h1 {
        color: #17365D;
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .turnamen-header p {
        color: #7B8798;
        font-size: 14px;
        line-height: 1.8;
    }

    .turnamen-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .turnamen-card {
        background: #FFFFFF;
        border: 1px solid #E8ECF2;
        border-radius: 20px;
        padding: 28px;
        transition: transform 0.25s ease, box-shadow 0.25s ease,
                    border-color 0.25s ease;
    }

    .turnamen-card:hover {
        transform: translateY(-6px) scale(1.02);
        border-color: #F4B942;
        box-shadow: 0 12px 28px rgba(23, 54, 93, 0.12);
    }

    .turnamen-game {
        display: inline-block;
        background: #EEF3F7;
        color: #17365D;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .turnamen-card h3 {
        color: #17365D;
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 18px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .turnamen-info {
        margin-bottom: 12px;
        color: #7B8798;
        font-size: 14px;
    }

    .turnamen-info strong {
        color: #253247;
        font-weight: 700;
    }

    .turnamen-detail {
        border-top: 1px solid #EEF1F5;
        margin-top: 20px;
        padding-top: 18px;
    }

        .detail-item {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 15px;
    }

    .detail-item > i {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        color: #C2942C;
    }

    .detail-item > div {
        flex: 1;
        min-width: 0;
    }

    .detail-item > div:not(:has(.kuota-progress)) {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .detail-label {
        color: #7B8798;
        font-size: 13px;
        margin-bottom: 0;
        white-space: nowrap;
    }

    .detail-value {
        color: #17365D;
        font-size: 14px;
        font-weight: 700;
        text-align: right;
    }

    .kuota-progress {
        height: 6px;
        width: 100%;
        background: #EEF1F5;
        border-radius: 10px;
        margin-top: 7px;
        overflow: hidden;
    }

    .kuota-progress-fill {
        height: 100%;
        background: #F4B942;
        border-radius: 10px;
        transition: width 0.3s ease;
    }

    .turnamen-card-line {
        height: 3px;
        width: 45px;
        background: #F4B942;
        border-radius: 5px;
        margin-top: 20px;
    }

    .turnamen-empty {
        grid-column: 1 / -1;
        background: #FFFFFF;
        border: 1px solid #E8ECF2;
        border-radius: 20px;
        padding: 45px 20px;
        text-align: center;
        color: #7B8798;
    }

    @media (max-width: 900px) {
        .turnamen-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .turnamen-container {
            padding: 10px 0 40px;
        }

        .turnamen-header h1 {
            font-size: 26px;
        }

        .turnamen-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .turnamen-card {
            transition: none;
        }

        .turnamen-card:hover {
            transform: none;
        }
    }
</style>
@endpush

@section('content')

<div class="turnamen-container">

    <div class="turnamen-header">
        <h1>Daftar Turnamen</h1>
        <p>
            Temukan berbagai turnamen ARCHAMP dan lihat informasi
            lengkap mengenai jadwal, kuota, serta biaya pendaftaran.
        </p>
    </div>

    <div class="turnamen-grid">

        @forelse ($turnamen as $item)

            @php
                $kuota = (int) $item->kuota_peserta;
                $terisi = (int) $item->pendaftaran_count;
                $persentase = $kuota > 0
                    ? min(100, ($terisi / $kuota) * 100)
                    : 0;
            @endphp

            <div class="turnamen-card">

                <span class="turnamen-game">
                    {{ $item->kategoriKompetisi->game->nama_game ?? 'Game' }}
                </span>

                <h3>{{ $item->nama_turnamen }}</h3>

                <p class="turnamen-info">
                    <strong>Kategori:</strong>
                    {{ $item->kategoriKompetisi->nama_kategori ?? '-' }}
                </p>

                <div class="turnamen-detail">

                    <div class="detail-item">
                        <i data-lucide="calendar-days"></i>
                        <div>
                            <div class="detail-label">Mulai</div>
                            <div class="detail-value">
                                {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M Y') }}
                            </div>
                        </div>
                    </div>

                    <div class="detail-item">
                        <i data-lucide="users"></i>
                        <div style="width: 100%;">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                                <div class="detail-label">Kuota Terisi</div>
                                <div class="detail-value">
                                {{ $terisi }} / {{ $kuota }}
                                </div>
                            </div>

                            <div class="kuota-progress">
                                <div class="kuota-progress-fill"
                                     style="width: {{ $persentase }}%">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="detail-item">
                        <i data-lucide="wallet"></i>
                        <div>
                            <div class="detail-label">Biaya Pendaftaran</div>
                            <div class="detail-value">
                                {{ $item->biaya_pendaftaran > 0
                                    ? 'Rp' . number_format($item->biaya_pendaftaran, 0, ',', '.')
                                    : 'Gratis' }}
                            </div>
                        </div>
                    </div>

                </div>

                <div class="turnamen-card-line"></div>

            </div>

        @empty

            <div class="turnamen-empty">
                <h3>Belum Ada Turnamen</h3>
                <p>Belum ada turnamen yang tersedia saat ini.</p>
            </div>

        @endforelse

    </div>

</div>

@endsection
