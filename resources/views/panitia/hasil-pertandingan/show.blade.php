
@extends('layouts.app')

@section('title', 'Detail Hasil Pertandingan')

@push('styles')
<style>
    .detail-page {
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
    }

    .detail-header {
        margin-bottom: 28px;
    }

    .detail-header h2 {
        color: #17365D;
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .detail-header p {
        color: #7B8798;
        font-size: 14px;
        margin: 0;
    }

    .detail-card {
        background: white;
        border: 1px solid #E8ECF2;
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 20px;
    }

    .detail-card-title {
        color: #17365D;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 22px;
    }

    .turnamen-info {
        background: #F7F8FA;
        border-radius: 10px;
        padding: 18px;
        text-align: center;
        margin-bottom: 25px;
    }

    .turnamen-info small {
        color: #7B8798;
        font-size: 12px;
    }

    .turnamen-info h3 {
        color: #17365D;
        font-size: 18px;
        font-weight: 800;
        margin: 6px 0 0;
    }

    .score-board {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 25px;
        text-align: center;
        padding: 20px 0;
    }

    .team-name {
        color: #17365D;
        font-size: 16px;
        font-weight: 700;
        max-width: 220px;
        overflow-wrap: anywhere;
    }

    .team-score {
        color: #17365D;
        font-size: 38px;
        font-weight: 800;
        margin-top: 10px;
    }

    .score-divider {
        color: #7B8798;
        font-size: 20px;
        font-weight: 700;
    }

    .winner-box {
        background: #E8F5EC;
        color: #267343;
        border-radius: 10px;
        padding: 15px;
        text-align: center;
        margin-top: 20px;
    }

    .winner-box small {
        display: block;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .winner-box strong {
        font-size: 16px;
    }

    .detail-list {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .detail-item small {
        display: block;
        color: #7B8798;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .detail-item strong {
        color: #253247;
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .detail-item a {
        color: #2863A6;
        text-decoration: none;
    }

    .detail-item a:hover {
        text-decoration: underline;
    }

    .btn-kembali,
    .btn-edit {
        display: inline-block;
        padding: 11px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-kembali {
        background: #EEF2F8;
        color: #17365D;
    }

    .btn-kembali:hover {
        background: #E0E7F0;
        color: #17365D;
    }

    .btn-edit {
        background: #17365D;
        color: white;
    }

    .btn-edit:hover {
        background: #102946;
        color: white;
    }

    .detail-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    @media (max-width: 600px) {
        .detail-header h2 {
            font-size: 23px;
        }

        .detail-card {
            padding: 18px;
        }

        .score-board {
            gap: 12px;
        }

        .team-name {
            font-size: 13px;
        }

        .team-score {
            font-size: 30px;
        }

        .detail-list {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="detail-page">

    <div class="detail-header">
        <h2>Detail Hasil Pertandingan</h2>
        <p>Informasi lengkap hasil pertandingan turnamen ARCHAMP.</p>
    </div>

    <div class="detail-card">

        <div class="turnamen-info">
            <small>TURNAMEN</small>
            <h3>{{ $hasil->turnamen->nama_turnamen ?? '-' }}</h3>
        </div>

        <div class="detail-card-title">
            Hasil Pertandingan
        </div>

        <div class="score-board">
            <div>
                <div class="team-name">
                    {{ $hasil->jadwalPertandingan->peserta1->nama_tim ?? '-' }}
                </div>
                <div class="team-score">
                    {{ $hasil->skor_peserta_1 }}
                </div>
            </div>

            <div class="score-divider">:</div>

            <div>
                <div class="team-name">
                    {{ $hasil->jadwalPertandingan->peserta2->nama_tim ?? '-' }}
                </div>
                <div class="team-score">
                    {{ $hasil->skor_peserta_2 }}
                </div>
            </div>
        </div>

        <div class="winner-box">
            <small>PEMENANG PERTANDINGAN</small>
            <strong>{{ $hasil->pemenang->nama_tim ?? '-' }}</strong>
        </div>

    </div>

    <div class="detail-card">

        <div class="detail-card-title">
            Informasi Pertandingan
        </div>

        <div class="detail-list">
            <div class="detail-item">
                <small>Tanggal Pertandingan</small>
                <strong>
                    {{ \Carbon\Carbon::parse($hasil->jadwalPertandingan->tanggal_pertandingan)->format('d-m-Y') }}
                </strong>
            </div>

            <div class="detail-item">
                <small>Jam Pertandingan</small>
                <strong>
                    {{ \Carbon\Carbon::parse($hasil->jadwalPertandingan->jam_pertandingan)->format('H:i') }}
                </strong>
            </div>

            <div class="detail-item">
                <small>Mode Pelaksanaan</small>
                <strong>
                    {{ $hasil->jadwalPertandingan->mode_pelaksanaan ?? '-' }}
                </strong>
            </div>

            <div class="detail-item">
                <small>Lokasi</small>
                <strong>
                    {{ $hasil->jadwalPertandingan->lokasi ?? '-' }}
                </strong>
            </div>

            <div class="detail-item">
                <small>Link Pertandingan</small>
                <strong>
                    @if($hasil->jadwalPertandingan->link_pertandingan)
                        <a href="{{ $hasil->jadwalPertandingan->link_pertandingan }}"
                           target="_blank" rel="noopener noreferrer">
                            Lihat Link
                        </a>
                    @else
                        -
                    @endif
                </strong>
            </div>
        </div>

    </div>

    <div class="detail-actions">
        <a href="{{ route('hasil-pertandingan.index') }}" class="btn-kembali">
            Kembali
        </a>

        <a href="{{ route('hasil-pertandingan.edit', $hasil->id) }}" class="btn-edit">
            Edit Hasil
        </a>
    </div>

</div>
@endsection
