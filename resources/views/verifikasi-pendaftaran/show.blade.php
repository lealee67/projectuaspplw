@extends('layouts.app')

@section('content')
<style>
    .archamp-title {
        color: #0B2545;
        font-weight: 700;
        letter-spacing: -0.02em;
    }
    .archamp-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        overflow: hidden;
    }
    .archamp-card-header {
        background-color: #F8FAFC;
        border-bottom: 1px solid #E2E8F0;
        padding: 1rem 1.5rem;
        font-weight: 600;
        color: #0B2545;
        font-size: 0.95rem;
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
        padding: 0.85rem 1.25rem;
        white-space: nowrap;
    }
    .archamp-table tbody td {
        padding: 0.95rem 1.25rem;
        border-bottom: 1px solid #F1F5F9;
        color: #334155;
        vertical-align: middle;
        font-size: 0.925rem;
    }
    .archamp-table tbody tr:last-child td {
        border-bottom: none;
    }
    .archamp-info-table th {
        color: #64748B;
        font-weight: 600;
        font-size: 0.875rem;
        padding: 0.65rem 0.75rem 0.65rem 0;
        vertical-align: top;
    }
    .archamp-info-table td {
        color: #0F172A;
        font-size: 0.925rem;
        padding: 0.65rem 0;
        vertical-align: top;
    }
    .badge-soft {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.95rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .badge-soft-warning { background-color: #FEF3C7; color: #B45309; }
    .badge-soft-success { background-color: #DCFCE7; color: #15803D; }
    .badge-soft-danger  { background-color: #FEE2E2; color: #B91C1C; }
    .badge-soft-neutral { background-color: #F1F5F9; color: #475569; }
    .btn-outline-archamp {
        border: 1px solid #CBD5E1;
        background-color: #FFFFFF;
        color: #0F172A;
        font-weight: 600;
        font-size: 0.85rem;
        border-radius: 10px;
        padding: 0.45rem 1rem;
        transition: all 0.15s ease;
    }
    .btn-outline-archamp:hover {
        background-color: #F8FAFC;
        border-color: #94A3B8;
        color: #0F172A;
    }
    .btn-soft-accept {
        border: 1px solid #86EFAC;
        background-color: #DCFCE7;
        color: #15803D;
        font-weight: 600;
        font-size: 0.875rem;
        border-radius: 10px;
        padding: 0.5rem 1.1rem;
        transition: all 0.15s ease;
    }
    .btn-soft-accept:hover {
        background-color: #BBF7D0;
        color: #166534;
    }
    .btn-soft-reject {
        border: 1px solid #FCA5A5;
        background-color: #FFFFFF;
        color: #B91C1C;
        font-weight: 600;
        font-size: 0.875rem;
        border-radius: 10px;
        padding: 0.5rem 1.1rem;
        transition: all 0.15s ease;
    }
    .btn-soft-reject:hover {
        background-color: #FEF2F2;
        color: #991B1B;
    }
    .btn-navy-archamp {
        background-color: #0B2545;
        border: 1px solid #0B2545;
        color: #FFFFFF;
        font-weight: 600;
        font-size: 0.875rem;
        border-radius: 10px;
        padding: 0.5rem 1.15rem;
        transition: all 0.15s ease;
    }
    .btn-navy-archamp:hover {
        background-color: #133866;
        border-color: #133866;
        color: #FFFFFF;
    }
</style>

<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="archamp-title mb-1">Detail Pendaftaran</h2>
            <p class="text-muted mb-0" style="font-size: 0.95rem;">
                Informasi lengkap pendaftaran tim, daftar anggota, dan aksi verifikasi peserta.
            </p>
        </div>

        <a href="{{ route('verifikasi-pendaftaran.index') }}" class="btn btn-outline-archamp">
            Kembali
        </a>
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Informasi Pendaftaran --}}
    <div class="archamp-card shadow-sm mb-4">
        <div class="archamp-card-header">
            Informasi Pendaftaran
        </div>

        <div class="card-body p-4">
            <table class="table table-borderless archamp-info-table mb-0">
                <tr>
                    <th width="200">Nama Turnamen</th>
                    <td>: <span class="fw-semibold">{{ $pendaftaran->turnamen->nama_turnamen ?? '-' }}</span></td>
                </tr>
                <tr>
                    <th>Nama Pendaftar</th>
                    <td>: {{ $pendaftaran->user->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nama Tim</th>
                    <td>: <span class="fw-semibold">{{ $pendaftaran->nama_tim ?? '-' }}</span></td>
                </tr>
                <tr>
                    <th>Tanggal Daftar</th>
                    <td>: {{ optional($pendaftaran->created_at)->format('d/m/Y H:i') ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>:
                        @if ($pendaftaran->status == 'menunggu')
                            <span class="badge-soft badge-soft-warning">Menunggu Verifikasi</span>
                        @elseif ($pendaftaran->status == 'terdaftar')
                            <span class="badge-soft badge-soft-success">Terdaftar</span>
                        @elseif ($pendaftaran->status == 'menunggu pembayaran')
                            <span class="badge-soft badge-soft-warning">Menunggu Pembayaran</span>
                        @elseif ($pendaftaran->status == 'ditolak')
                            <span class="badge-soft badge-soft-danger">Ditolak</span>
                        @else
                            <span class="badge-soft badge-soft-neutral">{{ ucfirst($pendaftaran->status ?? '-') }}</span>
                        @endif
                    </td>
                </tr>
                @if ($pendaftaran->status == 'ditolak')
                    <tr>
                        <th>Alasan Penolakan</th>
                        <td>: <span class="text-danger fw-medium">{{ $pendaftaran->alasan_penolakan ?? '-' }}</span></td>
                    </tr>
                @endif
            </table>
        </div>
    </div>

    {{-- Bukti Pembayaran --}}
    @if ($pendaftaran->turnamen->biaya_pendaftaran > 0)
        <div class="archamp-card shadow-sm mb-4">
            <div class="archamp-card-header">
                Bukti Pembayaran
            </div>

            <div class="card-body p-4">
                @if ($pendaftaran->pembayaran && $pendaftaran->pembayaran->bukti_pembayaran)
                    <p class="mb-2">
                        Status Pembayaran:
                        <strong>{{ ucfirst($pendaftaran->pembayaran->status) }}</strong>
                    </p>

                    <a href="{{ asset('storage/' . $pendaftaran->pembayaran->bukti_pembayaran) }}"
                    target="_blank">
                        <img
                            src="{{ asset('storage/' . $pendaftaran->pembayaran->bukti_pembayaran) }}"
                            alt="Bukti Pembayaran"
                            class="img-fluid rounded border"
                            style="max-width: 400px;"
                        >
                    </a>

                    <small class="text-muted d-block mt-2">
                        Klik gambar untuk melihat ukuran penuh.
                    </small>
                @else
                    <p class="text-muted mb-0">
                        Peserta belum mengunggah bukti pembayaran.
                    </p>
                @endif
            </div>
        </div>
    @endif

    {{-- Data Anggota --}}
    <div class="archamp-card shadow-sm mb-4">
        <div class="archamp-card-header d-flex justify-content-between align-items-center">
            <span>Data Anggota</span>
            <span class="badge-soft badge-soft-neutral">
                {{ $pendaftaran->detailPendaftaran->count() }} Anggota
            </span>
        </div>

        <div class="table-responsive">
            <table class="table archamp-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Anggota</th>
                        <th>Identitas</th>
                        <th>Posisi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pendaftaran->detailPendaftaran as $anggota)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration }}</td>
                            <td class="fw-semibold text-dark">{{ $anggota->nama_anggota }}</td>
                            <td>{{ $anggota->identitas_anggota }}</td>
                            <td>{{ $anggota->posisi ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                Belum ada data anggota.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Verifikasi --}}
    @if ($pendaftaran->status == 'menunggu')
        <div class="archamp-card shadow-sm">
            <div class="archamp-card-header">
                Verifikasi Pendaftaran
            </div>

            <div class="card-body p-4">
                <p class="text-muted mb-3" style="font-size: 0.925rem;">
                    Apakah pendaftaran ini akan disetujui atau ditolak?
                </p>

                <div class="d-flex flex-wrap gap-2">
                    {{-- Terima pendaftaran --}}
                    <form action="{{ route('verifikasi-pendaftaran.update-status', $pendaftaran->id) }}"
                          method="POST"
                          onsubmit="return confirm('Terima pendaftaran ini?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="terdaftar">

                        <button type="submit" class="btn btn-soft-accept">
                            Terima Pendaftaran
                        </button>
                    </form>

                    {{-- Tolak pendaftaran --}}
                    <button type="button"
                            class="btn btn-soft-reject"
                            data-bs-toggle="modal"
                            data-bs-target="#tolakPendaftaranModal">
                        Tolak Pendaftaran
                    </button>
                </div>

                {{-- Modal Alasan Penolakan --}}
                <div class="modal fade" id="tolakPendaftaranModal" tabindex="-1"
                     aria-labelledby="tolakPendaftaranLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow" style="border-radius: 16px; overflow: hidden;">
                            <div class="modal-header bg-light border-bottom px-4 py-3">
                                <h5 class="modal-title fw-bold archamp-title fs-6" id="tolakPendaftaranLabel">
                                    Alasan Penolakan
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{ route('verifikasi-pendaftaran.update-status', $pendaftaran->id) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <div class="modal-body p-4">
                                    <input type="hidden" name="status" value="ditolak">

                                    <div class="mb-2">
                                        <label for="alasan_penolakan" class="form-label fw-semibold text-dark" style="font-size: 0.9rem;">
                                            Masukkan Alasan Penolakan
                                        </label>

                                        <textarea name="alasan_penolakan"
                                                  id="alasan_penolakan"
                                                  class="form-control @error('alasan_penolakan') is-invalid @enderror"
                                                  rows="4"
                                                  maxlength="500"
                                                  style="border-radius: 10px;"
                                                  placeholder="Tuliskan alasan penolakan..."
                                                  required>{{ old('alasan_penolakan') }}</textarea>

                                        @error('alasan_penolakan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                        <small class="text-muted d-block mt-1">
                                            Maksimal 500 karakter.
                                        </small>
                                    </div>
                                </div>

                                <div class="modal-footer bg-light border-top px-4 py-3">
                                    <button type="button" class="btn btn-outline-archamp" data-bs-dismiss="modal">
                                        Batal
                                    </button>

                                    <button type="submit"
                                            class="btn btn-navy-archamp"
                                            onclick="return confirm('Yakin ingin menolak pendaftaran ini?')">
                                        Konfirmasi Penolakan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@if ($errors->has('alasan_penolakan') && $pendaftaran->status == 'menunggu')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('tolakPendaftaranModal');
            if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                const modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            }
        });
    </script>
@endif
@endsection
