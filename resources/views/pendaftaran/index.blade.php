@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Pendaftaran Saya</h3>
        <a href="{{ route('pendaftaran.create') }}" class="btn btn-primary">+ Daftar Turnamen</a>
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
                    <th>Game / Kategori</th>
                    <th>Tim / Peserta</th>
                    <th>Anggota</th>
                    <th>Status</th>
                    <th>Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pendaftaran as $p)
                    @php
                        $badge = match ($p->status) {
                            'diterima' => 'bg-success',
                            'ditolak'  => 'bg-danger',
                            default    => 'bg-warning text-dark',
                        };
                    @endphp
                    <tr>
                        <td>{{ $pendaftaran->firstItem() + $loop->index }}</td>
                        <td>{{ $p->turnamen->nama_turnamen ?? '-' }}</td>
                        <td>
                            {{ $p->turnamen->kategoriKompetisi->game->nama_game ?? '-' }}<br>
                            <small class="text-muted">{{ $p->turnamen->kategoriKompetisi->nama_kategori ?? '-' }}</small>
                        </td>
                        <td>{{ $p->nama_tim ?? $p->detailPendaftaran->first()->nama_anggota ?? '-' }}</td>
                        <td>
                            {{ $p->detailPendaftaran->count() }} orang
                            <small class="d-block text-muted">
                                {{ $p->detailPendaftaran->pluck('nama_anggota')->implode(', ') }}
                            </small>
                        </td>
                        <td><span class="badge {{ $badge }}">{{ ucfirst($p->status) }}</span></td>
                        <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Anda belum mendaftar di turnamen mana pun.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $pendaftaran->links() }}
</div>
@endsection
