@push('styles')
<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }

    .page-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--navy);
    }

    .btn-primary-custom {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--navy);
        color: #fff;
        padding: 9px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
    }

    .btn-primary-custom:hover {
        background: var(--navy-dark);
    }

    .table-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .data-table th,
    .data-table td {
        padding: 12px 16px;
        text-align: left;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }

    .data-table th {
        background: #F8FAFC;
        color: var(--muted);
        font-weight: 700;
        font-size: 12px;
    }

    .data-table tr:last-child td {
        border-bottom: none;
    }

    .action-group {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .action-group form {
        display: inline;
        margin: 0;
    }

    .btn-edit {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 6px;
        background: #EEF2F8;
        color: var(--navy);
        font-size: 12px;
        font-weight: 600;
    }

    .btn-delete {
        padding: 5px 10px;
        border-radius: 6px;
        background: #FEE2E2;
        color: #B91C1C;
        border: none;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
</style>
@endpush

@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Data Games</h3>

        <a href="{{ route('games.create') }}" class="btn btn-primary">
            + Tambah Game
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Game</th>
                        <th>Developer</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($games as $game)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $game->nama_game }}</td>
                            <td>{{ $game->developer }}</td>
                            <td>{{ $game->status }}</td>
                            <td>
                                <a href="{{ route('games.edit', $game->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('games.destroy', $game->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus game ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada data game.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
