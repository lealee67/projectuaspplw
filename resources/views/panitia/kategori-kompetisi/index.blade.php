@extends('layouts.app')

@section('title', 'Kategori Kompetisi - Archamp')
@push('styles')
<style>
    .kk { max-width: 1250px; margin: 0 auto; }
    .kk-head { display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 14px; margin-bottom: 22px; }
    .kk-head h1 { font-size: 27px; font-weight: 800; color: var(--navy); margin: 0 0 4px; }
    .kk-sub { font-size: 13px; color: var(--muted); margin: 0; }
    .kk-alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 16px; line-height: 1.7; }
    .kk-alert.ok { background: #DCFCE7; color: #15803D; }
    .kk-alert.err { background: #FEE4E2; color: #B42318; }
    .kk-card { background: #fff; border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }
    .kk-table-wrap { overflow-x: auto; }
    .kk-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .kk-table th { background: #F4F6FA; color: #4A5A70; font-weight: 700; text-align: left; padding: 11px 16px; white-space: nowrap; }
    .kk-table td { padding: 13px 16px; border-top: 1px solid #EEF1F6; color: var(--text); vertical-align: middle; }
    .kk-table tbody tr:hover td { background: #FAFBFD; }
    .kk-muted { color: var(--muted); }
    .kk-empty { text-align: center; color: var(--muted); padding: 32px 16px !important; }
    .kk-name { font-weight: 800; color: var(--navy); }
    .kk-chip { display: inline-block; font-size: 12px; font-weight: 700; padding: 3px 11px; border-radius: 20px; }
    .kk-chip.aktif { background: #DCFCE7; color: #15803D; }
    .kk-chip.nonaktif { background: #EDF0F5; color: #66758A; }
    .kk-actions { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
    .kk-btn { display: inline-block; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; font-family: inherit; background: var(--navy); color: #fff; border: 1px solid var(--navy); }
    .kk-btn:hover { background: var(--navy-dark); color: var(--gold); }
    .kk-btn.sm { padding: 6px 12px; font-size: 12px; }
    .kk-btn.edit { background: #fff; color: var(--navy); border-color: var(--border); }
    .kk-btn.edit:hover { border-color: var(--navy); background: #F8FAFC; color: var(--navy); }
    .kk-btn.del { background: #fff; color: #B42318; border-color: #F1C0BB; }
    .kk-btn.del:hover { background: #FEE4E2; color: #B42318; }
    .kk-btn.del:disabled { background: #fff; color: #C5CCD6; border-color: var(--border); cursor: not-allowed; }
</style>
@endpush

@section('content')
<div class="kk">

    <div class="kk-head">
        <div>
            <h1>Kategori Kompetisi</h1>
            <p class="kk-sub">Kategori kompetisi yang tersedia. Kategori yang sudah dipakai di turnamen tidak dapat dihapus.</p>
        </div>
        <a href="{{ route('kategori-kompetisi.create') }}" class="kk-btn">+ Tambah kategori</a>
    </div>

    @if (session('success'))
        <div class="kk-alert ok">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="kk-alert err">{{ session('error') }}</div>
    @endif

    <div class="kk-card">
        <div class="kk-table-wrap">
            <table class="kk-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Game</th>
                        <th>Nama Kategori</th>
                        <th>Tipe Peserta</th>
                        <th>Minimal Anggota</th>
                        <th>Maksimal Anggota</th>
                        <th>Status</th>
                        <th>Dipakai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kategori as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->game->nama_game ?? '-' }}</td>
                            <td>{{ $item->nama_kategori }}</td>
                            <td>{{ $item->tipe_peserta }}</td>
                            <td>{{ $item->minimal_anggota }}</td>
                            <td>{{ $item->maksimal_anggota }}</td>
                            <td>{{ $item->status }}</td>
                            <td>{{ $item->turnamen_count }} turnamen</td>
                            <td style="white-space: nowrap;">
                                <a href="{{ route('kategori-kompetisi.edit', $item->id) }}" class="kk-btn sm edit">Edit</a>

                                @if ($item->turnamen_count == 0)
                                    <form action="{{ route('kategori-kompetisi.destroy', $item->id) }}" method="POST" style="display: inline;"
                                          onsubmit="return confirm('Hapus kategori {{ $item->nama_kategori }}?')
">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="kk-btn sm del">Hapus</button>
                                    </form>
                                @else
                                    <button type="button" class="kk-btn sm del" disabled title="Kategori sudah dipakai di turnamen">Hapus</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="kk-empty">Belum ada kategori kompetisi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
