@extends('layouts.app')

@section('title', 'Data Games - ARCHAMP')

@push('styles')
<style>
    .gm { max-width: 1250px; margin: 0 auto; }
    .gm-head { display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 14px; margin-bottom: 22px; }
    .gm-head h1 { font-size: 27px; font-weight: 800; color: var(--navy); margin: 0 0 4px; }
    .gm-sub { font-size: 13px; color: var(--muted); margin: 0; }

    .gm-alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 16px; line-height: 1.7; }
    .gm-alert.ok { background: #DCFCE7; color: #15803D; }
    .gm-alert.err { background: #FEE4E2; color: #B42318; }

    .gm-card { background: #fff; border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }
    .gm-table-wrap { overflow-x: auto; }
    .gm-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .gm-table th { background: #F4F6FA; color: #4A5A70; font-weight: 700; text-align: left; padding: 11px 16px; white-space: nowrap; }
    .gm-table td { padding: 13px 16px; border-top: 1px solid #EEF1F6; color: var(--text); vertical-align: middle; }
    .gm-table tbody tr:hover td { background: #FAFBFD; }
    .gm-muted { color: var(--muted); }
    .gm-empty { text-align: center; color: var(--muted); padding: 32px 16px !important; }

    .gm-name { font-weight: 800; color: var(--navy); }

    .gm-chip { display: inline-block; font-size: 12px; font-weight: 700; padding: 3px 11px; border-radius: 20px; }
    .gm-chip.aktif { background: #DCFCE7; color: #15803D; }
    .gm-chip.nonaktif { background: #EDF0F5; color: #66758A; }

    .gm-actions { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
    .gm-btn { display: inline-block; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; font-family: inherit; background: var(--navy); color: #fff; border: 1px solid var(--navy); }
    .gm-btn:hover { background: var(--navy-dark); color: var(--gold); }
    .gm-btn.sm { padding: 6px 12px; font-size: 12px; }
    .gm-btn.edit { background: #fff; color: var(--navy); border-color: var(--border); }
    .gm-btn.edit:hover { border-color: var(--navy); background: #F8FAFC; color: var(--navy); }
    .gm-btn.del { background: #fff; color: #B42318; border-color: #F1C0BB; }
    .gm-btn.del:hover { background: #FEE4E2; color: #B42318; }
    .gm-btn.del:disabled { background: #fff; color: #C5CCD6; border-color: var(--border); cursor: not-allowed; }
</style>
@endpush

@section('content')
<div class="gm">

    <div class="gm-head">
        <div>
            <h1>Data Games</h1>
            <p class="gm-sub">Game yang dipertandingkan. Game yang sudah punya kategori kompetisi tidak dapat dihapus.</p>
        </div>
        <a href="{{ route('games.create') }}" class="gm-btn">+ Tambah game</a>
    </div>

    @if (session('success'))
        <div class="gm-alert ok">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="gm-alert err">{{ session('error') }}</div>
    @endif

    <div class="gm-card">
        <div class="gm-table-wrap">
            <table class="gm-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama game</th>
                        <th>Developer</th>
                        <th>Status</th>
                        <th style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($games as $game)
                        @php $dipakai = ($game->kategori_kompetisi_count ?? 0) > 0; @endphp
                        <tr>
                            <td class="gm-muted">{{ $loop->iteration }}</td>
                            <td class="gm-name">{{ $game->nama_game }}</td>
                            <td>{{ $game->developer }}</td>
                            <td><span class="gm-chip {{ $game->status }}">{{ ucfirst($game->status) }}</span></td>
                            <td>
                                <div class="gm-actions">
                                    <a href="{{ route('games.edit', $game->id) }}" class="gm-btn sm edit">Edit</a>

                                    <form action="{{ route('games.destroy', $game->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus game {{ $game->nama_game }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="gm-btn sm del" @disabled($dipakai)
                                                @if ($dipakai) title="Sudah dipakai oleh kategori kompetisi" @endif>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="gm-empty">Belum ada data game.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
