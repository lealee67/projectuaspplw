
@extends('layouts.app')

@section('title', 'Tambah Hasil Pertandingan')

@push('styles')
<style>
    .hasil-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .hasil-header {
        margin-bottom: 25px;
    }

    .hasil-header h1 {
        color: #17365D;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .hasil-card {
        background: #fff;
        border-radius: 12px;
        padding: 28px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06);
    }

    .form-label {
        font-weight: 600;
        color: #17365D;
    }

    .form-control,
    .form-select {
        padding: 11px 13px;
        border-radius: 8px;
    }

    .score-input {
        text-align: center;
        font-size: 20px;
        font-weight: 700;
    }

    .score-separator {
        font-size: 22px;
        font-weight: 700;
        color: #17365D;
        text-align: center;
        padding-top: 35px;
    }

    .btn-simpan {
        background: #17365D;
        color: white;
        border: none;
        padding: 11px 22px;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-simpan:hover {
        background: #102947;
        color: white;
    }

    .btn-kembali {
        background: #e9ecef;
        color: #333;
        padding: 11px 22px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-kembali:hover {
        background: #dfe3e6;
        color: #333;
    }

    .info-box {
        background: #fff8e6;
        border: 1px solid #f4d58d;
        color: #755719;
        border-radius: 8px;
        padding: 13px 15px;
        margin-bottom: 22px;
    }
</style>
@endpush

@section('content')
<div class="hasil-container">
    <div class="hasil-header">
        <h1>Tambah Hasil Pertandingan</h1>
        <p class="text-muted">Masukkan skor pertandingan yang sudah selesai.</p>
    </div>

    <div class="hasil-card">
        @if ($jadwal->isEmpty())
            <div class="info-box">
                Belum ada pertandingan selesai yang belum memiliki hasil.
            </div>

            <a href="{{ route('hasil-pertandingan.index') }}" class="btn-kembali">
                Kembali
            </a>
        @else
            <div class="info-box">
                Pemenang akan ditentukan otomatis berdasarkan skor tertinggi.
                Skor kedua peserta tidak boleh sama.
            </div>

            <form action="{{ route('hasil-pertandingan.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label for="jadwal_pertandingan_id" class="form-label">
                        Pertandingan
                    </label>

                    <select name="jadwal_pertandingan_id"
                            id="jadwal_pertandingan_id"
                            class="form-select @error('jadwal_pertandingan_id') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Pertandingan --</option>

                        @foreach ($jadwal as $item)
                            <option value="{{ $item->id }}"
                                {{ old('jadwal_pertandingan_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->turnamen->nama_turnamen ?? 'Turnamen' }}
                                |
                                {{ $item->peserta1->nama_tim ?? 'Peserta 1' }}
                                vs
                                {{ $item->peserta2->nama_tim ?? 'Peserta 2' }}
                                |
                                {{ $item->tanggal_pertandingan }}
                            </option>
                        @endforeach
                    </select>

                    @error('jadwal_pertandingan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <label class="form-label">Skor Pertandingan</label>

                <div class="row align-items-start mb-4">
                    <div class="col-md-5">
                        <label class="form-label text-muted">
                            Peserta 1
                        </label>

                        <input type="number"
                               name="skor_peserta_1"
                               class="form-control score-input @error('skor_peserta_1') is-invalid @enderror"
                               value="{{ old('skor_peserta_1') }}"
                               min="0"
                               required>

                        @error('skor_peserta_1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-2 score-separator">VS</div>

                    <div class="col-md-5">
                        <label class="form-label text-muted">
                            Peserta 2
                        </label>

                        <input type="number"
                               name="skor_peserta_2"
                               class="form-control score-input @error('skor_peserta_2') is-invalid @enderror"
                               value="{{ old('skor_peserta_2') }}"
                               min="0"
                               required>

                        @error('skor_peserta_2')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('hasil-pertandingan.index') }}" class="btn-kembali">
                        Batal
                    </a>

                    <button type="submit" class="btn-simpan">
                        Simpan Hasil
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
