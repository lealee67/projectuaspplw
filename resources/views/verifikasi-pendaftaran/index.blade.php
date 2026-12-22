@extends('layouts.app')

@section('content')
<style>
    .archamp-title {
        color: #0B2545;
        font-weight: 700;
        letter-spacing: -0.02em;
    }
    .archamp-table-card {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        overflow: hidden;
    }
    .archamp-table {
        margin-bottom: 0;
    }
    .archamp-table thead th {
        background-color: #F8FAFC;
        color: #475569;
        font-size: 0.85rem;
        font-weight: 600;
        border-bottom: 1px solid #E2E8F0;
        padding: 1rem 1.25rem;
        white-space: nowrap;
    }
    .archamp-table tbody td {
        padding: 1.1rem 1.25rem;
        border-bottom: 1px solid #F1F5F9;
        color: #334155;
        vertical-align: middle;
        font-size: 0.925rem;
    }
    .archamp-table tbody tr:last-child td {
        border-bottom: none;
    }
    .archamp-table tbody tr:hover {
        background-color: #F8FAFC;
    }
    .badge-soft {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.95rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .badge-soft-warning {
        background-color: #FEF3C7;
        color: #B45309;
    }
    .badge-soft-success {
        background-color: #DCFCE7;
        color: #15803D;
    }
    .badge-soft-danger {
        background-color: #FEE2E2;
        color: #B91C1C;
    }
    .btn-outline-archamp {
        border: 1px solid #CBD5E1;
        background-color: #FFFFFF;
        color: #0F172A;
        font-weight: 600;
        font-size: 0.85rem;
        border-radius: 10px;
        padding: 0.4rem 1rem;
        transition: all 0.15s ease;
    }
    .btn-outline-archamp:hover {
        background-color: #F8FAFC;
        border-color: #94A3B8;
        color: #0F172A;
    }
</style>

<div class="container py-4">

    {{-- Header --}}
    <div class="mb-4">
        <h2 class="archamp-title mb-1">Verifikasi Pendaftaran</h2>
        <p class="text-muted mb-0" style="font-size: 0.95rem;">
            Daftar pendaftaran peserta turnamen. Klik detail untuk meninjau anggota tim dan memperbarui status verifikasi.
        </p>
    </div>

    {{-- Alert Success --}}
    @if (session('success'))
        <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter by Status --}}
    @php
        $filter = request()->query('filter', 'all');
    @endphp
    <form method="GET" action="{{ route('verifikasi-pendaftaran.index') }}">
    <select name="filter" class="form-select" onchange="this.form.submit()">
        <option value="all" {{ $filter == 'all' ? 'selected' : '' }}>
            Semua Status
        </option>
        <option value="menunggu" {{ $filter == 'menunggu' ? 'selected' : '' }}>
            Menunggu Verifikasi
        </option>
        <option value="terdaftar" {{ $filter == 'terdaftar' ? 'selected' : '' }}>
            Terdaftar
        </option>
        <option value="menunggu pembayaran" {{ $filter == 'menunggu pembayaran' ? 'selected' : '' }}>
            Menunggu Pembayaran
        </option>
        <option value="ditolak" {{ $filter == 'ditolak' ? 'selected' : '' }}>
            Ditolak
        </option>
    </select>
</form>
    <br>

    {{-- Table Card --}}
    <div class="archamp-table-card shadow-sm">
        <div class="table-responsive">
            <table class="table archamp-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Tim</th>
                        <th>Turnamen</th>
                        <th>Pendaftar</th>
                        <th class="text-center">Anggota</th>
                        <th>Tgl Daftar</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pendaftaran as $p)
                        <tr>
                            <td class="text-muted">{{ $pendaftaran->firstItem() + $loop->index }}</td>
                            <td class="fw-bold text-dark">{{ $p->nama_tim ?? '-' }}</td>
                            <td>{{ $p->turnamen->nama_turnamen ?? '-' }}</td>
                            <td>{{ $p->user->nama ?? '-' }}</td>
                            <td class="text-center">{{ $p->detailPendaftaran->count() }}</td>
                            <td>{{ $p->created_at->format('d/m/Y') }}</td>

                            <td>
                                @if ($p->status == 'menunggu')
                                    <span class="badge-soft badge-soft-warning">Menunggu Verifikasi</span>
                                @elseif ($p->status == 'terdaftar')
                                    <span class="badge-soft badge-soft-success">Terdaftar</span>
                                @elseif ($p->status == 'menunggu pembayaran')
                                    <span class="badge-soft badge-soft-warning">Menunggu Pembayaran</span>
                                @elseif ($p->status == 'ditolak')
                                    <span class="badge-soft badge-soft-danger">Ditolak</span>
                                @else
                                    <span class="badge-soft" style="background:#F1F5F9;color:#475569;">{{ ucfirst($p->status) }}</span>
                                @endif
                            </td>

                            <td class="text-end">
                                <a href="{{ route('verifikasi-pendaftaran.show', $p->id) }}"
                                   class="btn btn-outline-archamp">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                Belum ada pendaftaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @include('components.pagination', ['paginator' => $pendaftaran])

</div>
@endsection
