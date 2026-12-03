@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Verifikasi Pendaftaran</h3>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Turnamen</th>
                    <th>Pendaftar</th>
                    <th>Nama Tim</th>
                    <th>Jumlah Anggota</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th style="width: 100px">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pendaftaran as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->turnamen->nama_turnamen ?? '-' }}</td>
                        <td>{{ $p->user->nama ?? '-' }}</td>
                        <td>{{ $p->nama_tim ?? '-' }}</td>
                        <td>{{ $p->detailPendaftaran->count() }}</td>
                        <td>{{ $p->created_at->format('d/m/Y') }}</td>

                        <td>
                            @if ($p->status == 'menunggu')
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @elseif ($p->status == 'diterima')
                                <span class="badge bg-success">Diterima</span>
                            @elseif ($p->status == 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('verifikasi-pendaftaran.show', $p->id) }}"
                               class="btn btn-sm btn-primary">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Belum ada pendaftaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
