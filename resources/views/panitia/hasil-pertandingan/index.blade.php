
@extends('layouts.app')

@section('title', 'Hasil Pertandingan')

@push('styles')
<style>
    .hasil-page {
        width: 100%;
    }

    .hasil-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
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

    .btn-tambah {
        background: #17365D;
        color: white;
        padding: 12px 20px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-tambah:hover {
        background: #102946;
        color: white;
    }

    .hasil-alert {
        padding: 14px 18px;
        border-radius: 10px;
        background: #E8F5EC;
        color: #267343;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .hasil-card {
        background: white;
        border: 1px solid #E8ECF2;
        border-radius: 16px;
        padding: 24px;
        overflow: hidden;
    }

    .hasil-card-title {
        color: #17365D;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .hasil-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .hasil-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .hasil-table thead {
        background: #F7F8FA;
    }

    .hasil-table th {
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

    .hasil-table td {
        padding: 17px 13px;
        color: #253247;
        font-size: 13px;
        border-bottom: 1px solid #EEF1F5;
        vertical-align: middle;
    }

    .hasil-table tbody tr:last-child td {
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

    .aksi-wrapper {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .btn-detail,
    .btn-edit,
    .btn-hapus {
        border: none;
        border-radius: 7px;
        padding: 7px 11px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-detail {
        background: #E8F5EC;
        color: #267343;
    }

    .btn-detail:hover {
        background: #D8EEDF;
        color: #267343;
    }

    .btn-edit {
        background: #EEF2F8;
        color: #17365D;
    }

    .btn-edit:hover {
        background: #E0E7F0;
        color: #17365D;
    }

    .btn-hapus {
        background: #FCEBEC;
        color: #C0393B;
    }

    .btn-hapus:hover {
        background: #F7DCDD;
        color: #C0393B;
    }

    .empty-hasil {
        text-align: center !important;
        padding: 45px 20px !important;
        color: #7B8798 !important;
    }

    @media (max-width: 768px) {
        .hasil-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .hasil-header h2 {
            font-size: 23px;
        }

        .hasil-card {
            padding: 17px;
        }
    }
</style>
@endpush

@section('content')
<div class="hasil-page">

    <div class="hasil-header">
        <div>
            <h2>Hasil Pertandingan</h2>
            <p>Pantau dan kelola hasil pertandingan turnamen ARCHAMP.</p>
        </div>

        <a href="{{ route('hasil-pertandingan.create') }}" class="btn-tambah">
            + Tambah Hasil
        </a>
    </div>

    @if(session('success'))
        <div class="hasil-alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="hasil-card">

        <div class="hasil-card-title">
            Daftar Hasil Pertandingan
        </div>

        <div class="hasil-table-wrapper">
            <table class="hasil-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Turnamen</th>
                        <th>Peserta 1</th>
                        <th>Skor</th>
                        <th>Peserta 2</th>
                        <th>Pemenang</th>
                        <th>Aksi</th>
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
                                {{ $item->jadwalPertandingan->peserta1->nama_tim ?? '-' }}
                            </td>

                            <td class="skor">
                                {{ $item->skor_peserta_1 }}
                                :
                                {{ $item->skor_peserta_2 }}
                            </td>

                            <td class="nama-peserta">
                                {{ $item->jadwalPertandingan->peserta2->nama_tim ?? '-' }}
                            </td>

                            <td>
                                <span class="badge-pemenang">
                                    {{ $item->pemenang->nama_tim ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="aksi-wrapper">
                                    <a href="{{ route('hasil-pertandingan.show', $item->id) }}"
                                       class="btn-detail">
                                        Detail
                                    </a>

                                    <a href="{{ route('hasil-pertandingan.edit', $item->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('hasil-pertandingan.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus hasil pertandingan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-hasil">
                                Belum ada hasil pertandingan yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
