@extends('layouts.app')

@section('title', 'Verifikasi Email - ARCHAMP')

@push('styles')
<style>
    .verify-page {
        width: 100%;
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 55px 20px;
        box-sizing: border-box;
        background: #F7F9FC;
    }

    .verify-card {
        width: 100%;
        max-width: 550px;
        background: #fff;
        padding: 40px;
        border-radius: 18px;
        border: 1px solid #E8ECF2;
        border-top: 4px solid #F4B942;
        box-shadow: 0 12px 35px rgba(23, 54, 93, 0.08);
        box-sizing: border-box;
    }

    .verify-heading {
        text-align: center;
        margin-bottom: 25px;
    }

    .verify-heading h1 {
        color: #17365D;
        font-size: 30px;
        font-weight: 800;
        line-height: 1.3;
        margin: 0 0 9px;
    }

    .verify-heading p {
        color: #7B8492;
        font-size: 14px;
        line-height: 1.7;
        margin: 0;
    }

    .verify-notice {
        width: 100%;
        padding: 14px 18px;
        margin-bottom: 22px;
        border-radius: 9px;
        background: #EAF4FF;
        border: 1px solid #CFE3F8;
        color: #17365D;
        font-size: 14px;
        line-height: 1.6;
        box-sizing: border-box;
    }

    .verify-instruction {
        color: #687486;
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 18px;
        text-align: center;
    }

    .verify-footer {
        text-align: center;
        color: #7B8492;
        font-size: 13px;
        margin-bottom: 15px;
    }

    .verify-button {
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

    .verify-button:hover {
        background: #244B78;
        box-shadow: 0 5px 14px rgba(23, 54, 93, 0.16);
        transform: translateY(-1px);
    }

    @media (max-width: 480px) {
        .verify-page {
            padding: 35px 16px;
        }

        .verify-card {
            padding: 30px 23px;
        }

        .verify-heading h1 {
            font-size: 25px;
        }
    }
</style>
@endpush

@section('content')
<div class="verify-page">
    <div class="verify-card">

        <div class="verify-heading">
            <h1>Verifikasi Alamat Email</h1>
            <p>
                Satu langkah lagi! Silakan verifikasi alamat email kamu
                untuk melanjutkan menggunakan ARCHAMP.
            </p>
        </div>

        @if (session('resent'))
            <div class="verify-notice" role="alert">
                Tautan verifikasi baru telah dikirim ke alamat email kamu.
            </div>
        @endif

        @if ($errors->any())
        <div class="verify-notice verify-error" role="alert">
        {{ $errors->first() }}
    </div>
    @endif

        <div class="verify-instruction">
            Sebelum melanjutkan, silakan periksa email kamu dan klik
            tautan verifikasi yang telah kami kirim.
        </div>

        <div class="verify-footer">
            Belum menerima email?
        </div>

        <form method="POST" action="{{ route('verification.resend') }}">
            @csrf

            <button type="submit" class="verify-button">
                Kirim Ulang Tautan Verifikasi
            </button>
        </form>

    </div>
</div>
@endsection
