@extends('layouts.app')

@section('title', 'Input Hasil Pertandingan - ARCHAMP')

@section('content')
<div style="max-width: 720px; margin: 0 auto;">

    <a href="{{ route('hasil-pertandingan.index', ['turnamen_id' => $turnamen->id]) }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Kembali</a>

    <h1 style="font-size: 27px; font-weight: 800; color: var(--navy); margin-bottom: 6px;">Input Hasil Pertandingan</h1>
    <p class="text-muted mb-4" style="font-size: 13px;">
        {{ $turnamen->nama_turnamen }},
        {{ \Carbon\Carbon::parse($jadwal->tanggal_pertandingan)->locale('id')->isoFormat('D MMMM YYYY') }}
        pukul {{ substr($jadwal->jam_pertandingan, 0, 5) }} WIB
    </p>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('hasil-pertandingan.store') }}" method="POST" class="card card-body">
        @csrf
        <input type="hidden" name="jadwal_pertandingan_id" value="{{ $jadwal->id }}">

        <div class="row align-items-end text-center g-3">
            <div class="col-5">
                <label class="form-label fw-bold" for="skor_peserta_1" style="color: var(--navy);">{{ $jadwal->nama_1 }}</label>
                <input type="number" min="0" max="999" id="skor_peserta_1" name="skor_peserta_1"
                       value="{{ old('skor_peserta_1') }}"
                       class="form-control form-control-lg text-center @error('skor_peserta_1') is-invalid @enderror" autofocus>
            </div>
            <div class="col-2 pb-2 text-muted fw-bold">vs</div>
            <div class="col-5">
                <label class="form-label fw-bold" for="skor_peserta_2" style="color: var(--navy);">{{ $jadwal->nama_2 }}</label>
                <input type="number" min="0" max="999" id="skor_peserta_2" name="skor_peserta_2"
                       value="{{ old('skor_peserta_2') }}"
                       class="form-control form-control-lg text-center @error('skor_peserta_2') is-invalid @enderror">
            </div>
        </div>

        <p class="text-muted mt-4 mb-3" style="font-size: 13px;">
            Pemenang ditentukan otomatis dari skor yang lebih tinggi. Skor seri tidak diterima.
        </p>

        <div>
            <button type="submit" class="btn" style="background: var(--navy); color: #fff; font-weight: 700;"
                    onclick="return confirm('Simpan hasil pertandingan ini?')">
                Simpan hasil
            </button>
        </div>
    </form>
</div>
@endsection
