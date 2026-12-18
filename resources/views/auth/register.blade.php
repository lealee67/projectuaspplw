@extends('layouts.app')

@section('title', 'Daftar - ARCHAMP')

@push('styles')
<style>
    .register-page {
        width: 100%;
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 55px 20px;
        box-sizing: border-box;
        background: #F7F9FC;
    }

    .register-card {
        width: 100%;
        max-width: 450px;
        background: #fff;
        padding: 40px;
        border-radius: 18px;
        border: 1px solid #E8ECF2;
        border-top: 4px solid #F4B942;
        box-shadow: 0 12px 35px rgba(23, 54, 93, 0.08);
        box-sizing: border-box;
    }

    .register-heading {
        text-align: center;
        margin-bottom: 30px;
    }

.register-heading h1 {
    color: #17365D;
    font-family: inherit;
    font-size: 30px !important;
    font-weight: 800;
    line-height: 1.3;
    letter-spacing: normal;
    margin: 0 0 9px;
}

    .register-heading p {
        color: #7B8492;
        font-size: 14px;
        line-height: 1.6;
        margin: 0;
    }

    .register-group {
        margin-bottom: 19px;
    }

    .register-group label {
        display: block;
        color: #263D5B;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .register-input {
        display: block;
        width: 100%;
        height: 48px;
        padding: 0 15px;
        border: 1px solid #DCE2EA;
        border-radius: 9px;
        font-size: 14px;
        color: #263D5B;
        box-sizing: border-box;
        outline: none;
        background: #FAFBFD;
        transition: all 0.2s ease;
    }

    .register-input::placeholder {
        color: #AAB2BE;
    }

    .register-input:focus {
        background: #fff;
        border-color: #17365D;
        box-shadow: 0 0 0 3px rgba(23, 54, 93, 0.08);
    }

    .register-input.is-invalid {
        border-color: #DC3545;
    }

    .register-error {
        display: block;
        color: #DC3545;
        font-size: 12px;
        margin-top: 7px;
    }

    .register-button {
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

    .register-button:hover {
        background: #244B78;
        box-shadow: 0 5px 14px rgba(23, 54, 93, 0.16);
        transform: translateY(-1px);
    }

    .register-login {
        text-align: center;
        margin-top: 25px;
        padding-top: 21px;
        border-top: 1px solid #EDF0F4;
        color: #7B8492;
        font-size: 13px;
    }

    .register-login a {
        color: #17365D;
        font-weight: 800;
        text-decoration: none;
        margin-left: 3px;
    }

    .register-login a:hover {
        color: #C58B1B;
    }

    @media (max-width: 480px) {
        .register-page {
            padding: 35px 16px;
        }

        .register-card {
            padding: 30px 23px;
        }

        .register-heading h1 {
            font-size: 25px;
        }
    }
</style>
@endpush

@section('content')
<div class="register-page">
    <div class="register-card">

        <div class="register-heading">
            <h1>Buat Akun ARCHAMP</h1>
            <p>Daftar sekarang dan ikuti kompetisi e-sports favoritmu.</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="register-group">
                <label for="nama">Nama Lengkap</label>
                <input
                    id="nama"
                    type="text"
                    name="nama"
                    class="register-input @error('nama') is-invalid @enderror"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                    autocomplete="name"
                    autofocus
                >

                @error('nama')
                    <span class="register-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="register-group">
                <label for="email">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    class="register-input @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    required
                    autocomplete="email"
                >

                @error('email')
                    <span class="register-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="register-group">
                <label for="password">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="register-input @error('password') is-invalid @enderror"
                    placeholder="Masukkan password"
                    required
                    autocomplete="new-password"
                >

                @error('password')
                    <span class="register-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="register-group">
                <label for="password-confirm">Konfirmasi Password</label>
                <input
                    id="password-confirm"
                    type="password"
                    name="password_confirmation"
                    class="register-input"
                    placeholder="Masukkan ulang password"
                    required
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="register-button">
                Daftar
            </button>
        </form>

        <div class="register-login">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login</a>
        </div>

    </div>
</div>
@endsection
