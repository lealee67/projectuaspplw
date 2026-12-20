
@extends('layouts.app')

@section('title', 'Login - ARCHAMP')

@push('styles')
<style>
    .login-page {
        width: 100%;
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 55px 20px;
        box-sizing: border-box;
        background: #F7F9FC;
    }

    .login-card {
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

    .login-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .login-heading h1 {
        color: #17365D;
        font-size: 30px;
        font-weight: 800;
        line-height: 1.3;
        margin: 0 0 9px;
    }

    .login-heading p {
        color: #7B8492;
        font-size: 14px;
        line-height: 1.6;
        margin: 0;
    }

    .login-form-group {
        margin-bottom: 19px;
    }

    .login-form-group label {
        display: block;
        color: #263D5B;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .login-input {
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

    .login-input::placeholder {
        color: #AAB2BE;
    }

    .login-input:focus {
        background: #fff;
        border-color: #17365D;
        box-shadow: 0 0 0 3px rgba(23, 54, 93, 0.08);
    }

    .login-input.is-invalid {
        border-color: #DC3545;
    }

    .login-error {
        display: block;
        color: #DC3545;
        font-size: 12px;
        margin-top: 7px;
    }

    .login-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin: 3px 0 20px;
        font-size: 13px;
    }

    .login-remember {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #7B8492;
    }

    .login-remember input {
        accent-color: #17365D;
        cursor: pointer;
    }

    .login-link {
        color: #17365D;
        font-weight: 700;
        text-decoration: none;
    }

    .login-link:hover {
        color: #C58B1B;
    }

    .login-button {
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

    .login-button:hover {
        background: #244B78;
        box-shadow: 0 5px 14px rgba(23, 54, 93, 0.16);
        transform: translateY(-1px);
    }

    .login-footer {
        border-top: 1px solid #EDF0F4;
        margin-top: 25px;
        padding-top: 21px;
        text-align: center;
        color: #7B8492;
        font-size: 13px;
    }

    .login-footer a {
        color: #17365D;
        font-weight: 700;
        text-decoration: none;
    }

    .login-footer a:hover {
        color: #C58B1B;
    }

    .regis-success {
            color: #247A43;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 15px;
        }

    @media (max-width: 480px) {
        .login-page {
            padding: 35px 16px;
        }

        .login-card {
            padding: 30px 23px;
        }

        .login-heading h1 {
            font-size: 25px;
        }
    }
</style>
@endpush

@section('content')
<div class="login-page">
    <div style="width: 100%; max-width: 450px;">

        @if (session('regis.success'))
            <div class="regis-success">
                <i class="fas fa-check-circle"></i>
                {{ session('regis.success') }}
            </div>
        @endif

        <div class="login-card">

        <div class="login-heading">
            <h1>Selamat Datang!</h1>
            <p>
                Login ke akun ARCHAMP kamu untuk melanjutkan.
            </p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="login-form-group">
                <label for="email">Alamat Email</label>

                <input
                    id="email"
                    type="email"
                    class="login-input @error('email') is-invalid @enderror"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email kamu"
                    required
                    autocomplete="email"
                    autofocus
                >

                @error('email')
                    <span class="login-error" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="login-form-group">
                <label for="password">Kata Sandi</label>

                <input
                    id="password"
                    type="password"
                    class="login-input @error('password') is-invalid @enderror"
                    name="password"
                    placeholder="Masukkan kata sandi kamu"
                    required
                    autocomplete="current-password"
                >

                @error('password')
                    <span class="login-error" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="login-options">
                <label class="login-remember">
                    <input
                        type="checkbox"
                        name="remember"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    Ingat saya
                </label>

                @if (Route::has('password.request'))
                    <a class="login-link" href="{{ route('password.request') }}">
                        Lupa Kata Sandi?
                    </a>
                @endif
            </div>

            <button type="submit" class="login-button">
                Login
            </button>
        </form>

        <div class="login-footer">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>
        
        </div>
    </div>
</div>
@endsection
