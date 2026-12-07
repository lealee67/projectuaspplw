
@extends('layouts.app')

@section('title', 'Jadwal Pertandingan')

@push('styles')
<style>
    .jadwal-page {
        width: 100%;
    }

    .jadwal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
    }

    .jadwal-header h2 {
        color: #17365D;
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .jadwal-header p {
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
        transition: background 0.2s;
    }

    .btn-tambah:hover {
        background: #102946;
        color: white;
    }

    .jadwal-alert {
        padding: 14px 18px;
        border-radius: 10px;
        background: #E8F5EC;
        color: #267343;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .jadwal-card {
        background: white;
        border: 1px solid #E8ECF2;
        border-radius: 16px;
        padding: 24px;
        overflow: hidden;
    }

    .jadwal-card-title {
        color: #17365D;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .jadwal-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .jadwal-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px;
    }

    .jadwal-table thead {
        background: #F7F8FA;
    }

    .jadwal-table th {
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

    .jadwal-table td {
        padding: 17px 13px;
        color: #253247;
        font-size: 13px;
        border-bottom: 1px solid #EEF1F5;
        vertical-align: middle;
    }

    .jadwal-table tbody tr {
        background: white;
    }

    .jadwal-table tbody tr:hover {
        background: white;
    }

    .jadwal-table tbody tr:last-child td {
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

    .tanggal-jadwal {
        white-space: nowrap;
    }

    .badge-mode,
    .badge-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-mode {
        background: #EEF2F8;
        color: #17365D;
    }

    .status-menunggu {
        background: #FFF5DF;
        color: #A87512;
    }

    .status-berlangsung {
        background: #E5F1FF;
        color: #2863A6;
    }

    .status-selesai {
        background: #E8F5EC;
        color: #267343;
    }

    .status-lain {
        background: #EEF1F5;
        color: #667085;
    }

    .aksi-wrapper {
        display: flex;
        align-items: center;
        gap: 7px;
    }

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

    .empty-jadwal {
        text-align: center !important;
        padding: 45px 20px !important;
        color: #7B8798 !important;
    }

    @media (max-width: 768px) {
        .jadwal-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .jadwal-header h2 {
            font-size: 23px;
        }

        .jadwal-card {
            padding: 17px;
        }
    }
</style>
@endpush

@section('content')
<div class="jadwal-page">

    <div class="jadwal-header">
        <div>
            <h2>Jadwal Pertandingan</h2>
            <p>Pantau dan kelola jadwal pertandingan turnamen ARCHAMP.</p>
        </div>

        <a href="{{ route('jadwal-pertandingan.create') }}" class="btn-tambah">
            + Tambah Jadwal
        </a>
    </div>

    @if(session('success'))
        <div class="jadwal-alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="jadwal-card">

        <div class="jadwal-card-title">
            Daftar Jadwal Pertandingan
        </div>

        <div class="jadwal-table-wrapper">
            <table class="jadwal-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Turnamen</th>
                        <th>Peserta 1</th>
                        <th>Peserta 2</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Mode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($jadwal as $item)
                        @php
                            $status = strtolower($item->status);
                        @endphp

                        <tr>
                            <td class="nomor">{{ $loop->iteration }}</td>

                            <td class="nama-turnamen">
                                {{ $item->turnamen->nama_turnamen ?? '-' }}
                            </td>

                            <td class="nama-peserta">
                                {{ $item->peserta1->nama_tim ?? '-' }}
                            </td>

                            <td class="nama-peserta">
                                {{ $item->peserta2->nama_tim ?? '-' }}
                            </td>

                            <td class="tanggal-jadwal">
                                {{ \Carbon\Carbon::parse($item->tanggal_pertandingan)->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->jam_pertandingan)->format('H:i') }}
                            </td>

                            <td>
                                <span class="badge-mode">
                                    {{ $item->mode_pelaksanaan }}
                                </span>
                            </td>

                            <td>
                                <span class="badge-status
                                    @if($status === 'menunggu') status-menunggu
                                    @elseif($status === 'berlangsung') status-berlangsung
                                    @elseif($status === 'selesai') status-selesai
                                    @else status-lain
                                    @endif">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td>
                                <div class="aksi-wrapper">
                                    <a href="{{ route('jadwal-pertandingan.edit', $item->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('jadwal-pertandingan.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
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
                            <td colspan="9" class="empty-jadwal">
                                Belum ada jadwal pertandingan yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
