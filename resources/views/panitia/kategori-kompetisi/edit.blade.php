@extends('layouts.app')

@section('title', 'Edit Kategori Kompetisi - Archamp')

@section('content')

<h1 style="color: #17365D; margin-bottom: 20px;">
    Edit Kategori Kompetisi
</h1>

<div style="background: white; padding: 25px; border-radius: 10px; max-width: 600px;">

    @if ($errors->any())
        <div style="color: #B42318; background: #FEE4E2; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($kategori->turnamen_count > 0)
        <p style="background: #FFF4D9; color: #7A560F; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
            Kategori ini dipakai oleh {{ $kategori->turnamen_count }} turnamen, jadi game dan tipe peserta tidak dapat diubah.
        </p>
    @endif

    <form action="{{ route('kategori-kompetisi.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Game</label>
        <select name="game_id" required>
            <option value="">-- Pilih Game --</option>
            @foreach ($games as $game)
                <option value="{{ $game->id }}"
                    {{ old('game_id', $kategori->game_id) == $game->id ? 'selected' : '' }}>
                    {{ $game->nama_game }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" maxlength="100"
               value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required>

        <br><br>

        <label>Tipe Peserta</label>
        <select name="tipe_peserta" required>
            @foreach (['Individu', 'Tim'] as $tipe)
                <option value="{{ $tipe }}"
                    {{ old('tipe_peserta', $kategori->tipe_peserta) === $tipe ? 'selected' : '' }}>
                    {{ $tipe }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Minimal Anggota</label>
        <input type="number" name="minimal_anggota" min="1"
               value="{{ old('minimal_anggota', $kategori->minimal_anggota) }}" required>

        <br><br>

        <label>Maksimal Anggota</label>
        <input type="number" name="maksimal_anggota" min="1"
               value="{{ old('maksimal_anggota', $kategori->maksimal_anggota) }}" required>

        <br><br>

        <label>Status</label>
        <select name="status" required>
            @foreach (['Aktif', 'Nonaktif'] as $status)
                <option value="{{ $status }}"
                    {{ old('status', $kategori->status) === $status ? 'selected' : '' }}>
                    {{ $status }}
                </option>
            @endforeach
        </select>

        <br><br>

        <button type="submit">
            Simpan Perubahan
        </button>

        <a href="{{ route('kategori-kompetisi.index') }}">
            Kembali
        </a>
    </form>

</div>

@endsection
