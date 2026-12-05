@extends('layouts.app')

@section('title', 'Hasil Pertandingan - ARCHAMP')

@section('content')
<div style="max-width: 1250px; margin: 0 auto;">

    <h1 style="font-size: 27px; font-weight: 800; color: var(--navy); margin-bottom: 6px;">Hasil Pertandingan</h1>
    <p class="text-muted mb-4" style="font-size: 13px;">
        Input skor tiap pertandingan. Pemenang ditentukan otomatis dari skor tertinggi, lalu langsung maju ke babak berikutnya.
    </p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('hasil-pertandingan.index') }}" class="row g-2 mb-4">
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
        <div class="alert alert-secondary">Pilih turnamen untuk melihat pertandingannya.</div>
    @elseif ($rounds->isEmpty())
        <div class="alert alert-info">
            Turnamen ini belum punya jadwal pertandingan.
            <a href="{{ route('jadwal-pertandingan.index', ['turnamen_id' => $turnamen->id]) }}">Susun jadwal terlebih dahulu</a>.
        </div>
    @else
        <h5 style="color: var(--navy); font-weight: 800;">{{ $turnamen->nama_turnamen }}</h5>
        @include('jadwal-pertandingan._matches', ['rounds' => $rounds, 'mode' => 'hasil'])

        <div class="mt-4">
            <a href="{{ route('penetapan-juara.show', $turnamen) }}" class="btn btn-outline-secondary">Lanjut ke penetapan juara</a>
        </div>
    @endif
</div>
@endsection
