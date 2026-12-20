@extends('layouts.app')

@section('content')
<style>
    .archamp-title {
        color: #0B2545;
        font-weight: 700;
        letter-spacing: -0.02em;
    }
    .archamp-table-card {
        background: #FFFFFF;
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
        font-size: 0.82rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border-bottom: 1px solid #E2E8F0;
        padding: 1rem 1.15rem;
        white-space: nowrap;
    }
    .archamp-table tbody td {
        padding: 1.05rem 1.15rem;
        border-bottom: 1px solid #F1F5F9;
        color: #334155;
        vertical-align: middle;
        font-size: 0.9rem;
    }
    .archamp-table tbody tr:last-child td {
        border-bottom: none;
    }
    .archamp-table tbody tr:hover {
        background-color: #F8FAFC;
    }
    .btn-navy-archamp {
        background-color: #0B2545;
        border: 1px solid #0B2545;
        color: #FFFFFF;
        font-weight: 600;
        font-size: 0.875rem;
        border-radius: 10px;
        padding: 0.55rem 1.15rem;
        transition: all 0.15s ease;
    }
    .btn-navy-archamp:hover {
        background-color: #133866;
        border-color: #133866;
        color: #FFFFFF;
    }
    .btn-outline-archamp {
        border: 1px solid #CBD5E1;
        background-color: #FFFFFF;
        color: #0F172A;
        font-weight: 600;
        font-size: 0.82rem;
        border-radius: 10px;
        padding: 0.38rem 0.85rem;
        transition: all 0.15s ease;
    }
    .btn-outline-archamp:hover {
        background-color: #F8FAFC;
        border-color: #94A3B8;
        color: #0F172A;
    }
    .btn-outline-danger-archamp {
        border: 1px solid #FCA5A5;
        background-color: #FFFFFF;
        color: #B91C1C;
        font-weight: 600;
        font-size: 0.82rem;
        border-radius: 10px;
        padding: 0.38rem 0.85rem;
        transition: all 0.15s ease;
    }
    .btn-outline-danger-archamp:hover {
        background-color: #FEF2F2;
        border-color: #F87171;
        color: #991B1B;
    }
    .badge-soft {
        display: inline-flex;
        align-items: center;
        padding: 0.32rem 0.85rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-soft-success {
        background-color: #DCFCE7;
        color: #15803D;
    }
    .badge-soft-warning {
        background-color: #FEF3C7;
        color: #B45309;
    }
    .badge-soft-neutral {
        background-color: #E2E8F0;
        color: #334155;
    }
</style>

<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h2 class="archamp-title mb-1">Data Turnamen</h2>
            <p class="text-muted mb-0" style="font-size: 0.925rem;">
                Kelola turnamen yang tersedia, jadwal pelaksanaan, kuota peserta, dan status pendaftaran.
            </p>
        </div>

        <a href="{{ route('turnamen.create') }}" class="btn btn-navy-archamp">
            + Tambah Turnamen
        </a>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- Table Card --}}
    <div class="archamp-table-card shadow-sm">
        <div class="table-responsive">
            <table class="table archamp-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 55px;">#</th>
                        <th>Turnamen</th>
                        <th>Game / Kategori</th>
                        <th>Tanggal</th>
                        <th>Pendaftar / Kuota</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($turnamen as $t)
                        @php
                            $status = strtolower($t->status ?? '');
                            $badgeClass = match ($status) {
                                'dibuka' => 'badge-soft-success',
                                'berlangsung' => 'badge-soft-warning',
                                default => 'badge-soft-neutral',
                            };
                        @endphp
                        <tr>
                            <td class="text-muted">{{ $turnamen->firstItem() + $loop->index }}</td>

                            <td class="fw-bold text-dark">
                                {{ $t->nama_turnamen }}
                            </td>

                            <td>
                                <div class="fw-semibold text-dark">
                                    {{ $t->kategoriKompetisi->game->nama_game ?? '-' }}
                                </div>
                                <div class="text-muted small">
                                    {{ $t->kategoriKompetisi->nama_kategori ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div>{{ $t->tanggal_mulai->format('d/m/Y') }}</div>
                                <div class="text-muted small">{{ $t->tanggal_selesai->format('d/m/Y') }}</div>
                            </td>

                            <td>
                                <span class="fw-semibold text-dark">{{ $t->pendaftaran_count }}</span>
                                <span class="text-muted">/ {{ $t->kuota_peserta }}</span>
                            </td>

                            <td>
                                Rp {{ number_format($t->biaya_pendaftaran, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="badge-soft {{ $badgeClass }}">
                                    {{ ucfirst($t->status) }}
                                </span>
                            </td>

                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <a href="{{ route('turnamen.edit', $t) }}" class="btn btn-outline-archamp">
                                        Edit
                                    </a>

                                    <form action="{{ route('turnamen.destroy', $t) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Hapus turnamen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger-archamp">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                Belum ada data turnamen.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if ($turnamen->hasPages())
        <div class="mt-3">
            {{ $turnamen->links() }}
        </div>
    @endif

</div>
@endsection
