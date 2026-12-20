
@extends('layouts.app')

@section('title', 'Hasil Pertandingan - ARCHAMP')

@push('styles')
<style>
    .guest-info-page {
        width: 100%;
    }

    .guest-info-header {
        margin-bottom: 28px;
    }

    .guest-info-header h2 {
        color: #17365D;
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .guest-info-header p {
        color: #7B8798;
        font-size: 14px;
        margin: 0;
    }

    .info-card {
        background: white;
        border: 1px solid #E8ECF2;
        border-radius: 16px;
        padding: 24px;
        overflow: hidden;
    }

    .info-card-title {
        color: #17365D;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .info-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .info-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .info-table thead {
        background: #F7F8FA;
    }

    .info-table th {
        color: #7B8798;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 15px 13px;
        text-align: left;
        border-bottom: 1px solid #E8ECF2;
        white-space: nowrap;
    }

    .info-table td {
        padding: 17px 13px;
        color: #253247;
        font-size: 13px;
        border-bottom: 1px solid #EEF1F5;
        vertical-align: middle;
    }

    .info-table tbody tr:last-child td {
        border-bottom: none;
    }

    .nomor {
        color: #7B8798;
        font-weight: 600;
    }

    .nama-turnamen {
        color: #17365D;
        font-weight: 700;
    }

    .nama-peserta {
        font-weight: 600;
    }

    .skor {
        color: #17365D;
        font-weight: 800;
        font-size: 15px;
        white-space: nowrap;
        text-align: center;
    }

    .badge-pemenang {
        display: inline-block;
        background: #E8F5EC;
        color: #267343;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .empty-info {
        text-align: center !important;
        padding: 45px 20px !important;
        color: #7B8798 !important;
    }

    @media (max-width: 768px) {
        .guest-info-header h2 {
            font-size: 23px;
        }

        .info-card {
            padding: 17px;
        }
    }
</style>
@endpush

@section('content')
<div class="guest-info-page">

    <div class="guest-info-header">
        <h2>Hasil Pertandingan</h2>
        <p>Lihat hasil pertandingan dan pemenang dari turnamen ARCHAMP.</p>
    </div>

    <div class="info-card">

        <div class="info-card-title">
            Daftar Hasil Pertandingan
        </div>

        <div class="info-table-wrapper">
            <table class="info-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Turnamen</th>
                        <th>Peserta 1</th>
                        <th>Skor</th>
                        <th>Peserta 2</th>
                        <th>Pemenang</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($hasil as $item)
                        <tr>
                            <td class="nomor">{{ $loop->iteration }}</td>

                            <td class="nama-turnamen">
                                {{ $item->turnamen->nama_turnamen ?? '-' }}
                            </td>

                            <td class="nama-peserta">
                                {{ $item->jadwalPertandingan?->peserta1?->nama_tim ?? '-' }}
                            </td>

                            <td class="skor">
                                {{ $item->skor_peserta_1 }}
                                :
                                {{ $item->skor_peserta_2 }}
                            </td>

                            <td class="nama-peserta">
                                {{ $item->jadwalPertandingan?->peserta2?->nama_tim ?? '-' }}
                            </td>

                            <td>
                                <span class="badge-pemenang">
                                    {{ $item->pemenang->nama_tim ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-info">
                                Belum ada hasil pertandingan yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('components.pagination', ['paginator' => $hasil])
    </div>
</div>
@endsection

