@extends('layouts.app')

@section('title', 'Konfirmasi Kata Sandi - ARCHAMP')

@push('styles')
<style>
    .confirm-page {
        width: 100%;
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 55px 20px;
        box-sizing: border-box;
        background: #F7F9FC;
    }

    .confirm-card {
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

    .confirm-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .confirm-heading h1 {
        color: #17365D;
        font-size: 30px;
        font-weight: 800;
        line-height: 1.3;
        margin: 0 0 9px;
    }

    .confirm-heading p {
        color: #7B8492;
        font-size: 14px;
        line-height: 1.6;
        margin: 0;
    }

    .confirm-form-group {
        margin-bottom: 23px;
    }

    .confirm-form-group label {
        display: block;
        color: #263D5B;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .confirm-input {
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

    .confirm-input::placeholder {
        color: #AAB2BE;
    }

    .confirm-input:focus {
        background: #fff;
        border-color: #17365D;
        box-shadow: 0 0 0 3px rgba(23, 54, 93, 0.08);
    }

    .confirm-input.is-invalid {
        border-color: #DC3545;
    }

    .confirm-error {
        display: block;
        color: #DC3545;
        font-size: 12px;
        margin-top: 7px;
    }

    .confirm-button {
        width: 100%;
        height: 49px;
        border: none;
        border-radius: 9px;
        background: #17365D;
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .confirm-button:hover {
        background: #244B78;
        box-shadow: 0 5px 14px rgba(23, 54, 93, 0.16);
        transform: translateY(-1px);
    }

    .confirm-forgot {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #17365D;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .confirm-forgot:hover {
        color: #C58B1B;
    }

    @media (max-width: 480px) {
        .confirm-page {
            padding: 35px 16px;
        }

        .confirm-card {
            padding: 30px 23px;
        }

        .confirm-heading h1 {
            font-size: 25px;
        }
    }
</style>
@endpush

@section('content')
<div class="confirm-page">
    <div class="confirm-card">

        <div class="confirm-heading">
            <h1>Konfirmasi Kata Sandi</h1>
            <p>
                Demi keamanan akun, silakan masukkan kembali
                kata sandi kamu untuk melanjutkan.
            </p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div class="confirm-form-group">
                <label for="password">Kata Sandi</label>

                <input
                    id="password"
                    type="password"
                    class="confirm-input @error('password') is-invalid @enderror"
                    name="password"
                    placeholder="Masukkan kata sandi kamu"
                    required
                    autocomplete="current-password"
                    autofocus
                >

                @error('password')
                    <span class="confirm-error" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <button type="submit" class="confirm-button">
                Konfirmasi Kata Sandi
            </button>
        </form>

        @if (Route::has('password.request'))
            <a class="confirm-forgot" href="{{ route('password.request') }}">
                Lupa Kata Sandi?
            </a>
        @endif

    </div>
</div>
@endsection
