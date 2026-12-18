@extends('layouts.app')

@section('title', 'Atur Ulang Kata Sandi - ARCHAMP')

@push('styles')
<style>
    .reset-page {
        width: 100%;
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 55px 20px;
        box-sizing: border-box;
        background: #F7F9FC;
    }

    .reset-card {
        width: 100%;
        max-width: 450px;
        padding: 40px;
        background: #fff;
        border: 1px solid #E8ECF2;
        border-top: 4px solid #F4B942;
        border-radius: 18px;
        box-shadow: 0 12px 35px rgba(23, 54, 93, 0.08);
        box-sizing: border-box;
    }

    .reset-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .reset-heading h1 {
        color: #17365D;
        font-size: 30px;
        font-weight: 800;
        line-height: 1.3;
        margin: 0 0 9px;
    }

    .reset-heading p {
        color: #7B8492;
        font-size: 14px;
        line-height: 1.6;
        margin: 0;
    }

    .reset-form-group {
        margin-bottom: 21px;
    }

    .reset-form-group label {
        display: block;
        color: #263D5B;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .reset-input {
        display: block;
        width: 100%;
        height: 48px;
        padding: 0 15px;
        border: 1px solid #DCE2EA;
        border-radius: 9px;
        background: #FAFBFD;
        color: #263D5B;
        font-size: 14px;
        box-sizing: border-box;
        outline: none;
        transition: all 0.2s ease;
    }

    .reset-input::placeholder {
        color: #AAB2BE;
    }

    .reset-input:focus {
        background: #fff;
        border-color: #17365D;
        box-shadow: 0 0 0 3px rgba(23, 54, 93, 0.08);
    }

    .reset-input.is-invalid {
        border-color: #DC3545;
    }

    .reset-error {
        display: block;
        color: #DC3545;
        font-size: 12px;
        margin-top: 7px;
    }

    .reset-button {
        width: 100%;
        height: 49px;
        margin-top: 5px;
        border: none;
        border-radius: 9px;
        background: #17365D;
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .reset-button:hover {
        background: #244B78;
        box-shadow: 0 5px 14px rgba(23, 54, 93, 0.16);
        transform: translateY(-1px);
    }

    @media (max-width: 480px) {
        .reset-page {
            padding: 35px 16px;
        }

        .reset-card {
            padding: 30px 23px;
        }

        .reset-heading h1 {
            font-size: 25px;
        }
    }
</style>
@endpush

@section('content')
<div class="reset-page">
    <div class="reset-card">

        <div class="reset-heading">
            <h1>Atur Ulang Kata Sandi</h1>
            <p>
                Buat kata sandi baru untuk akun ARCHAMP kamu
                agar bisa kembali masuk.
            </p>
        </div>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="reset-form-group">
                <label for="email">Alamat Email</label>

                <input
                    id="email"
                    type="email"
                    class="reset-input @error('email') is-invalid @enderror"
                    name="email"
                    value="{{ $email ?? old('email') }}"
                    placeholder="Masukkan email kamu"
                    required
                    autocomplete="email"
                    autofocus
                >

                @error('email')
                    <span class="reset-error" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="reset-form-group">
                <label for="password">Kata Sandi Baru</label>

                <input
                    id="password"
                    type="password"
                    class="reset-input @error('password') is-invalid @enderror"
                    name="password"
                    placeholder="Masukkan kata sandi baru"
                    required
                    autocomplete="new-password"
                >

                @error('password')
                    <span class="reset-error" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="reset-form-group">
                <label for="password-confirm">Konfirmasi Kata Sandi Baru</label>

                <input
                    id="password-confirm"
                    type="password"
                    class="reset-input"
                    name="password_confirmation"
                    placeholder="Masukkan ulang kata sandi baru"
                    required
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="reset-button">
                Simpan Kata Sandi Baru
            </button>
        </form>

    </div>
</div>
@endsection
