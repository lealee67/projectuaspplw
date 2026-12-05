@extends('layouts.app')

@section('title', 'Jadwal Pertandingan - ARCHAMP')

@section('content')
<div style="max-width: 1250px; margin: 0 auto;">

    <h1 style="font-size: 27px; font-weight: 800; color: var(--navy); margin-bottom: 6px;">Jadwal Pertandingan</h1>
    <p class="text-muted mb-4" style="font-size: 13px;">
        Susun bracket single elimination dari peserta yang sudah diterima, lalu atur tanggal, jam, dan lokasi tiap pertandingan.
    </p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('jadwal-pertandingan.index') }}" class="row g-2 mb-4">
        <div class="col-md-6">
            <select name="turnamen_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- Pilih turnamen --</option>
                @foreach ($daftarTurnamen as $t)
                    <option value="{{ $t->id }}" @selected($turnamen && $turnamen->id === $t->id)>{{ $t->nama_turnamen }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" style="background: var(--navy); border-color: var(--navy);">Tampilkan</button>
        </div>
    </form>

    @if (! $turnamen)
        <div class="alert alert-secondary">Pilih turnamen untuk melihat atau menyusun jadwal pertandingannya.</div>
    @else
        <div class="card mb-3">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h5 class="mb-1" style="color: var(--navy); font-weight: 800;">{{ $turnamen->nama_turnamen }}</h5>
                    <div class="text-muted" style="font-size: 13px;">
                        {{ $turnamen->kategoriKompetisi->game->nama_game ?? '-' }},
                        {{ $turnamen->kategoriKompetisi->nama_kategori ?? '-' }}
                        &nbsp;|&nbsp; Status turnamen: <strong>{{ ucfirst($turnamen->status) }}</strong>
                        &nbsp;|&nbsp; Peserta diterima: <strong>{{ $jumlahDiterima }}</strong>
                    </div>
                </div>

                <div>
                    @if ($rounds->isEmpty())
                        <form action="{{ route('jadwal-pertandingan.generate', $turnamen) }}" method="POST"
                              onsubmit="return confirm('Susun bracket otomatis dari {{ $jumlahDiterima }} peserta yang diterima? Pendaftaran sebaiknya sudah ditutup.')">
                            @csrf
                            <button class="btn" @disabled($jumlahDiterima < 2)
                                    style="background: var(--gold); color: var(--navy); font-weight: 700;">
                                Susun bracket otomatis
                            </button>
                        </form>
                    @else
                        <form action="{{ route('jadwal-pertandingan.reset', $turnamen) }}" method="POST"
                              onsubmit="return confirm('Hapus semua jadwal turnamen ini? Tindakan ini tidak dapat dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger">Reset jadwal</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        @if ($rounds->isEmpty())
            <div class="alert alert-info">
                @if ($jumlahDiterima < 2)
                    Belum bisa menyusun bracket. Dibutuhkan minimal 2 peserta berstatus <strong>diterima</strong>
                    (verifikasi pendaftaran terlebih dahulu).
                @else
                    Jadwal belum disusun. Klik <strong>Susun bracket otomatis</strong> untuk membuat pertandingan
                    dari {{ $jumlahDiterima }} peserta. Jika jumlah peserta bukan pangkat 2, sebagian peserta
                    mendapat bye (langsung maju ke babak berikutnya).
                @endif
            </div>
        @else
            @include('jadwal-pertandingan._matches', ['rounds' => $rounds, 'mode' => 'jadwal'])
        @endif
    @endif
</div>
@endsection
