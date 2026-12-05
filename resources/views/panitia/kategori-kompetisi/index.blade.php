@extends('layouts.app')

@section('title', 'Kategori Kompetisi - Archamp')

@section('content')

<h1 style="color: #17365D; margin-bottom: 20px;">
    Kategori Kompetisi
</h1>

<a href="{{ route('kategori-kompetisi.create') }}"
   style="display: inline-block; background: #17365D; color: white; padding: 10px 18px; text-decoration: none; border-radius: 6px; margin-bottom: 20px;">
    + Tambah Kategori
</a>

@if (session('success'))
    <p style="color: green; margin-bottom: 15px;">
        {{ session('success') }}
    </p>
@endif

@if (session('error'))
    <p style="color: #B42318; background: #FEE4E2; padding: 12px 16px; border-radius: 8px; margin-bottom: 15px;">
        {{ session('error') }}
    </p>
@endif

<div style="background: white; padding: 20px; border-radius: 10px; overflow-x: auto;">

    <table style="width: 100%; border-collapse: collapse;">

        <thead>
            <tr style="background: #f4f6f9;">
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
                        <a href="{{ route('kategori-kompetisi.edit', $item->id) }}"
                           style="display: inline-block; background: #F4B942; color: #17365D; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600;">
                            Edit
                        </a>

                        <form action="{{ route('kategori-kompetisi.destroy', $item->id) }}" method="POST" style="display: inline;"
                              onsubmit="return confirm('Hapus kategori {{ $item->nama_kategori }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    style="background: #B42318; color: white; border: 0; padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 20px;">
                        Belum ada kategori kompetisi.
                    </td>
                </tr>
            @endforelse

        </tbody>
    </table>

</div>

@endsection
