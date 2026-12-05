@extends('layouts.app')

@section('title', 'Atur Jadwal Pertandingan - ARCHAMP')

@section('content')
@php
    $mode = old('mode_pelaksanaan', $jadwal->mode_pelaksanaan);
@endphp

<div style="max-width: 720px; margin: 0 auto;">

    <a href="{{ route('jadwal-pertandingan.index', ['turnamen_id' => $turnamen->id]) }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Kembali</a>

    <h1 style="font-size: 27px; font-weight: 800; color: var(--navy); margin-bottom: 6px;">Atur Jadwal Pertandingan</h1>
    <p class="text-muted mb-4" style="font-size: 13px;">
        {{ $turnamen->nama_turnamen }} (turnamen berlangsung
        {{ $turnamen->tanggal_mulai->format('d/m/Y') }} sampai {{ $turnamen->tanggal_selesai->format('d/m/Y') }})
    </p>

    <div class="card mb-4">
        <div class="card-body text-center" style="font-size: 16px;">
            <span class="{{ $jadwal->nama_1 ? 'fw-bold' : 'text-muted fst-italic' }}">{{ $jadwal->nama_1 ?? 'Menunggu pemenang' }}</span>
            <span class="mx-3 text-muted">vs</span>
            <span class="{{ $jadwal->nama_2 ? 'fw-bold' : 'text-muted fst-italic' }}">{{ $jadwal->nama_2 ?? 'Menunggu pemenang' }}</span>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('jadwal-pertandingan.update', $jadwal->id) }}" method="POST" class="card card-body">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="tanggal_pertandingan">Tanggal</label>
                <input type="date" id="tanggal_pertandingan" name="tanggal_pertandingan"
                       min="{{ $turnamen->tanggal_mulai->toDateString() }}"
                       max="{{ $turnamen->tanggal_selesai->toDateString() }}"
                       value="{{ old('tanggal_pertandingan', \Carbon\Carbon::parse($jadwal->tanggal_pertandingan)->toDateString()) }}"
                       class="form-control @error('tanggal_pertandingan') is-invalid @enderror">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="jam_pertandingan">Jam (WIB)</label>
                <input type="time" id="jam_pertandingan" name="jam_pertandingan"
                       value="{{ old('jam_pertandingan', substr($jadwal->jam_pertandingan, 0, 5)) }}"
                       class="form-control @error('jam_pertandingan') is-invalid @enderror">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label" for="mode_pelaksanaan">Mode pelaksanaan</label>
            <select id="mode_pelaksanaan" name="mode_pelaksanaan" class="form-select @error('mode_pelaksanaan') is-invalid @enderror">
                <option value="online" @selected($mode === 'online')>Online</option>
                <option value="offline" @selected($mode === 'offline')>Offline</option>
            </select>
        </div>

        <div class="mb-3" id="grup-lokasi">
            <label class="form-label" for="lokasi">Lokasi</label>
            <input type="text" id="lokasi" name="lokasi" maxlength="255"
                   value="{{ old('lokasi', $jadwal->lokasi) }}"
                   placeholder="Contoh: Aula Gedung A, Lantai 2"
                   class="form-control @error('lokasi') is-invalid @enderror">
        </div>

        <div class="mb-3" id="grup-link">
            <label class="form-label" for="link_pertandingan">Link pertandingan <small class="text-muted">(opsional)</small></label>
            <input type="url" id="link_pertandingan" name="link_pertandingan" maxlength="255"
                   value="{{ old('link_pertandingan', $jadwal->link_pertandingan) }}"
                   placeholder="https://..."
                   class="form-control @error('link_pertandingan') is-invalid @enderror">
        </div>

        <div>
            <button type="submit" class="btn" style="background: var(--navy); color: #fff; font-weight: 700;">Simpan jadwal</button>
        </div>
    </form>
</div>

<script>
    (function () {
        var mode = document.getElementById('mode_pelaksanaan');
        function sinkron() {
            document.getElementById('grup-lokasi').style.display = mode.value === 'offline' ? '' : 'none';
            document.getElementById('grup-link').style.display = mode.value === 'online' ? '' : 'none';
        }
        mode.addEventListener('change', sinkron);
        sinkron();
    })();
</script>
@endsection
