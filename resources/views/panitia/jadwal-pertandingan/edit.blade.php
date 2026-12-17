
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Jadwal Pertandingan</h2>

        <a href="{{ route('jadwal-pertandingan.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('jadwal-pertandingan.update', $jadwal->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="turnamen_id" class="form-label">Turnamen</label>
                    <select name="turnamen_id" id="turnamen_id" class="form-select" required>
                        <option value="">Pilih Turnamen</option>
                        @foreach($turnamen as $item)
                            <option value="{{ $item->id }}"
                                {{ old('turnamen_id', $jadwal->turnamen_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_turnamen }}
                            </option>
                        @endforeach
                    </select>
                    @error('turnamen_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="peserta_1_id" class="form-label">Peserta 1</label>
                    <select name="peserta_1_id" id="peserta_1_id" class="form-select" required>
                        <option value="">Pilih Peserta 1</option>
                        @foreach($pendaftaran as $item)
                            <option value="{{ $item->id }}"
                                {{ old('peserta_1_id', $jadwal->peserta_1_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_tim }}
                            </option>
                        @endforeach
                    </select>
                    @error('peserta_1_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="peserta_2_id" class="form-label">Peserta 2</label>
                    <select name="peserta_2_id" id="peserta_2_id" class="form-select" required>
                        <option value="">Pilih Peserta 2</option>
                        @foreach($pendaftaran as $item)
                            <option value="{{ $item->id }}"
                                {{ old('peserta_2_id', $jadwal->peserta_2_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_tim }}
                            </option>
                        @endforeach
                    </select>
                    @error('peserta_2_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tanggal_pertandingan" class="form-label">Tanggal Pertandingan</label>
                    <input type="date" name="tanggal_pertandingan" id="tanggal_pertandingan"
                           class="form-control"
                           value="{{ old('tanggal_pertandingan', $jadwal->tanggal_pertandingan) }}" required>
                    @error('tanggal_pertandingan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="jam_pertandingan" class="form-label">Jam Pertandingan</label>
                    <input type="time" name="jam_pertandingan" id="jam_pertandingan"
                           class="form-control"
                           value="{{ old('jam_pertandingan', $jadwal->jam_pertandingan) }}" required>
                    @error('jam_pertandingan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="mode_pelaksanaan" class="form-label">Mode Pelaksanaan</label>
                    <select name="mode_pelaksanaan" id="mode_pelaksanaan" class="form-select" required>
                        <option value="">Pilih Mode</option>
                        <option value="Online" {{ old('mode_pelaksanaan', $jadwal->mode_pelaksanaan) == 'Online' ? 'selected' : '' }}>Online</option>
                        <option value="Offline" {{ old('mode_pelaksanaan', $jadwal->mode_pelaksanaan) == 'Offline' ? 'selected' : '' }}>Offline</option>
                    </select>
                    @error('mode_pelaksanaan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="lokasi" class="form-label">Lokasi</label>
                    <input type="text" name="lokasi" id="lokasi"
                           class="form-control"
                           value="{{ old('lokasi', $jadwal->lokasi) }}"
                           placeholder="Masukkan lokasi pertandingan">
                    @error('lokasi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="link_pertandingan" class="form-label">Link Pertandingan</label>
                    <input type="url" name="link_pertandingan" id="link_pertandingan"
                           class="form-control"
                           value="{{ old('link_pertandingan', $jadwal->link_pertandingan) }}"
                           placeholder="https://...">
                    @error('link_pertandingan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="">Pilih Status</option>
                        <option value="Menunggu" {{ old('status', $jadwal->status) == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Berlangsung" {{ old('status', $jadwal->status) == 'Berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="Selesai" {{ old('status', $jadwal->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('jadwal-pertandingan.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </form>

        </div>
    </div>
</div>
@endsection
