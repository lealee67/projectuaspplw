
@extends('layouts.app')

@section('title', 'Edit Hasil Pertandingan')

@push('styles')
<style>
    .hasil-page {
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
    }

    .hasil-header {
        margin-bottom: 28px;
    }

    .hasil-header h2 {
        color: #17365D;
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .hasil-header p {
        color: #7B8798;
        font-size: 14px;
        margin: 0;
    }

    .hasil-card {
        background: white;
        border: 1px solid #E8ECF2;
        border-radius: 16px;
        padding: 28px;
    }

    .form-title {
        color: #17365D;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 22px;
    }

    .info-box {
        background: #F7F8FA;
        border: 1px solid #E8ECF2;
        border-radius: 10px;
        padding: 17px;
        margin-bottom: 25px;
    }

    .info-label {
        display: block;
        color: #7B8798;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 6px;
        text-transform: uppercase;
    }

    .info-value {
        color: #17365D;
        font-size: 14px;
        font-weight: 700;
    }

    .team-name {
        color: #17365D;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 10px;
        overflow-wrap: anywhere;
    }

    .score-input {
        width: 100%;
        padding: 13px;
        border: 1px solid #DCE2EA;
        border-radius: 9px;
        text-align: center;
        font-family: inherit;
        font-size: 22px;
        font-weight: 800;
        color: #17365D;
        outline: none;
    }

    .score-input:focus {
        border-color: #17365D;
    }

    .score-input.is-invalid {
        border-color: #C0393B;
    }

    .score-wrapper {
        display: grid;
        grid-template-columns: 1fr 70px 1fr;
        align-items: start;
        gap: 15px;
    }

    .score-separator {
        text-align: center;
        font-size: 20px;
        font-weight: 800;
        color: #7B8798;
        padding-top: 35px;
    }

    @media (max-width: 600px) {
        .score-wrapper {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .score-separator {
            padding-top: 0;
            margin: 0;
        }
    }

    .invalid-feedback {
        display: block;
        color: #C0393B;
        font-size: 12px;
        margin-top: 6px;
    }

    .info-note {
        background: #FFF8E6;
        border: 1px solid #F4D58D;
        color: #755719;
        border-radius: 9px;
        padding: 13px 15px;
        font-size: 12px;
        margin-top: 22px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 28px;
    }

    .btn-kembali,
    .btn-simpan {
        display: inline-block;
        padding: 11px 20px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-kembali {
        background: #EEF2F8;
        color: #17365D;
        border: none;
    }

    .btn-kembali:hover {
        background: #E0E7F0;
        color: #17365D;
    }

    .btn-simpan {
        background: #17365D;
        color: white;
        border: none;
    }

    .btn-simpan:hover {
        background: #102946;
        color: white;
    }

    @media (max-width: 600px) {
        .hasil-header h2 {
            font-size: 23px;
        }

        .hasil-card {
            padding: 18px;
        }

        .score-separator {
            padding-top: 0;
            margin: 12px 0;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-actions a,
        .form-actions button {
            text-align: center;
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="hasil-page">

    <div class="hasil-header">
        <h2>Edit Hasil Pertandingan</h2>
        <p>Perbarui skor pertandingan turnamen ARCHAMP.</p>
    </div>

    <div class="hasil-card">

        <div class="form-title">
            Informasi Pertandingan
        </div>

        <div class="info-box">
            <div style="margin-bottom: 15px;">
                <span class="info-label">Turnamen</span>
                <span class="info-value">
                    {{ $hasil->turnamen->nama_turnamen ?? '-' }}
                </span>
            </div>

            <div>
                <span class="info-label">Peserta</span>
                <span class="info-value">
                    {{ $hasil->jadwalPertandingan->peserta1->nama_tim ?? '-' }}
                    vs
                    {{ $hasil->jadwalPertandingan->peserta2->nama_tim ?? '-' }}
                </span>
            </div>
        </div>

        <form action="{{ route('hasil-pertandingan.update', $hasil->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="form-title">
                Perbarui Skor
            </div>

            <div class="score-wrapper">
                <div>
                    <div class="team-name">
                        {{ $hasil->jadwalPertandingan->peserta1->nama_tim ?? 'Peserta 1' }}
                    </div>

                    <input type="number"
                           name="skor_peserta_1"
                           class="score-input @error('skor_peserta_1') is-invalid @enderror"
                           value="{{ old('skor_peserta_1', $hasil->skor_peserta_1) }}"
                           min="0"
                           required>

                    @error('skor_peserta_1')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="score-separator">
                    VS
                </div>

                <div>
                    <div class="team-name">
                        {{ $hasil->jadwalPertandingan->peserta2->nama_tim ?? 'Peserta 2' }}
                    </div>

                    <input type="number"
                           name="skor_peserta_2"
                           class="score-input @error('skor_peserta_2') is-invalid @enderror"
                           value="{{ old('skor_peserta_2', $hasil->skor_peserta_2) }}"
                           min="0"
                           required>

                    @error('skor_peserta_2')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="info-note">
                Pemenang akan diperbarui otomatis berdasarkan skor tertinggi.
                Skor kedua peserta tidak boleh sama.
            </div>

            <div class="form-actions">
                <a href="{{ route('hasil-pertandingan.index') }}"
                   class="btn-kembali">
                    Batal
                </a>

                <button type="submit" class="btn-simpan">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
