
@extends('layouts.app')

@section('title', 'Hasil Pertandingan - ARCHAMP')

@push('styles')
<style>
    .hasil-wrapper {
        width: 100%;
    }

    .hasil-header {
        margin-bottom: 28px;
    }

    .hasil-header h2 {
        color: #17365D;
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .hasil-header p {
        color: #7B8798;
        font-size: 14px;
        margin: 0;
    }

    .hasil-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .hasil-card {
        background: white;
        border: 1px solid #E8ECF2;
        border-radius: 18px;
        padding: 24px;
        min-width: 0;
    }

    .hasil-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }

    .game-badge, .status-badge {
        padding: 8px 13px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .game-badge {
        background: #EEF3F7;
        color: #17365D;
    }

    .status-badge {
        background: #E8F5EC;
        color: #267343;
    }

    .nama-turnamen {
        color: #17365D;
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .kategori {
        color: #7B8798;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .pemenang-box {
        background: #FFF9EB;
        border: 1px solid #F2E3B5;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 16px;
    }

    .pemenang-label {
        color: #B88620;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .pemenang-nama {
        color: #17365D;
        font-size: 17px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .skor-box {
        background: #F8F9FB;
        border: 1px solid #EEF1F5;
        border-radius: 14px;
        padding: 20px 14px;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 8px;
        text-align: center;
        min-height: 145px;
    }

    .peserta-nama {
        color: #17365D;
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
        min-height: 36px;
    }

    .peserta-skor {
        color: #17365D;
        font-size: 29px;
        font-weight: 800;
        margin-top: 8px;
    }

    .vs {
        color: #C2942C;
        font-size: 13px;
        font-weight: 800;
    }

    .empty-hasil {
        grid-column: 1 / -1;
        background: white;
        border: 1px solid #E8ECF2;
        border-radius: 16px;
        padding: 45px 20px;
        text-align: center;
        color: #7B8798;
    }

    .hasil-pagination {
        margin-top: 25px;
    }

    @media (max-width: 1100px) {
        .hasil-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .hasil-grid {
            grid-template-columns: 1fr;
        }

        .hasil-header h2 {
            font-size: 23px;
        }

        .hasil-card {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')
<div class="hasil-wrapper">

    <div class="hasil-header">
        <h2>Hasil Pertandingan</h2>
        <p>Lihat rekap skor akhir dan pemenang pertandingan turnamen ARCHAMP.</p>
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
                            <td class="nomor">{{ $hasil->firstItem() + $loop->index }}</td>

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

