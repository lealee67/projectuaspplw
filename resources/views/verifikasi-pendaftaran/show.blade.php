@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Detail Pendaftaran</h3>
        <a href="{{ route('verifikasi-pendaftaran.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- informasi pendaftaran --}}
    <div class="card mb-4">
        <div class="card-header">
            <strong>Informasi Pendaftaran</strong>
        </div>

        <div class="card-body">
            <table class="table table-borderless mb-0">
                <tr>
                    <th width="200">Nama Turnamen</th>
                    <td>: {{ $pendaftaran->turnamen->nama_turnamen ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nama Pendaftar</th>
                    <td>: {{ $pendaftaran->user->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nama Tim</th>
                    <td>: {{ $pendaftaran->nama_tim ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal Daftar</th>
                    <td>: {{ $pendaftaran->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>:
                        @if ($pendaftaran->status == 'menunggu')
                            <span class="badge bg-warning text-dark">Menunggu</span>
                        @elseif ($pendaftaran->status == 'diterima')
                            <span class="badge bg-success">Diterima</span>
                        @elseif ($pendaftaran->status == 'ditolak')
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>
                </tr>
                @if ($pendaftaran->status == 'ditolak')
                    <tr>
                        <th>Alasan Penolakan</th>
                        <td>: {{ $pendaftaran->alasan_penolakan ?? '-' }}</td>
                    </tr>
                @endif
            </table>
        </div>
    </div>

    {{-- data anggota --}}
    <div class="card mb-4">
        <div class="card-header">
            <strong>Data Anggota</strong>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Anggota</th>
                            <th>Identitas</th>
                            <th>Posisi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pendaftaran->detailPendaftaran as $anggota)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $anggota->nama_anggota }}</td>
                                <td>{{ $anggota->identitas_anggota }}</td>
                                <td>{{ $anggota->posisi ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    Belum ada data anggota.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- verifikasi --}}
    @if ($pendaftaran->status == 'menunggu')
        <div class="card">
            <div class="card-header">
                <strong>Verifikasi Pendaftaran</strong>
            </div>

            <div class="card-body">
                <p>Apakah pendaftaran ini akan diterima atau ditolak?</p>

                <div class="d-flex gap-2">
                    {{--terima pendaftaran--}}
                    <form action="{{ route('verifikasi-pendaftaran.update-status', $pendaftaran->id) }}"
                          method="POST"
                          onsubmit="return confirm('Terima pendaftaran ini?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="diterima">

                        <button type="submit" class="btn btn-success">
                            Terima Pendaftaran
                        </button>
                    </form>

                    {{--tolak pendaftaran--}}
                    <button type="button"
                        class="btn btn-danger"
                        data-bs-toggle="modal"
                        data-bs-target="#tolakPendaftaranModal">
                            Tolak Pendaftaran
                    </button>

                     {{-- alasan penolakan --}}
                    <div class="modal fade" id="tolakPendaftaranModal" tabindex="-1"
                        aria-labelledby="tolakPendaftaranLabel" aria-hidden="true">

                        <div class="modal-dialog">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title" id="tolakPendaftaranLabel">
                                        Alasan Penolakan
                                    </h5>
                                    <button type="button" class="btn-close"
                                            data-bs-dismiss="modal"></button>
                                </div>

                                <form action="{{ route('verifikasi-pendaftaran.update-status', $pendaftaran->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <div class="modal-body">
                                        <input type="hidden" name="status" value="ditolak">

                                        <div class="mb-3">
                                            <label for="alasan_penolakan" class="form-label">
                                                Masukkan Alasan Penolakan
                                            </label>

                                            <textarea
                                                name="alasan_penolakan"
                                                id="alasan_penolakan"
                                                class="form-control"
                                                rows="4"
                                                maxlength="500"
                                                placeholder="Tuliskan alasan penolakan..."
                                                required>{{ old('alasan_penolakan') }}</textarea>

                                            @error('alasan_penolakan')
                                                <div class="text-danger mt-1">
                                                    {{ $message }}
                                                </div>
                                            @enderror

                                            <small class="text-muted">
                                                Maksimal 500 karakter.
                                            </small>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">
                                            Batal
                                        </button>

                                        <button type="submit" class="btn btn-danger"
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
        </div>
    @endif
</div>
@endsection
