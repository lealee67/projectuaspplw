@extends('layouts.app')

@section('title', 'Pembayaran Turnamen - ARCHAMP')

@push('styles')
<style>
    .payment-page {
        max-width: 1050px;
        margin: 0 auto;
    }

    .payment-header {
        margin-bottom: 28px;
    }

    .payment-eyebrow {
        color: #B88A26;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 7px;
    }

    .payment-header h2 {
        color: var(--navy);
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .payment-header p {
        color: var(--muted);
        font-size: 14px;
        margin: 0;
    }

    .payment-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 15px;
        padding: 28px;
        box-shadow: 0 3px 12px rgba(23, 54, 93, 0.04);
    }

    .payment-section-title {
        color: var(--navy);
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .payment-detail {
        background: #F7F8FA;
        border: 1px solid var(--border);
        border-radius: 11px;
        padding: 20px;
    }

    .detail-label {
        color: var(--muted);
        font-size: 12px;
        margin-bottom: 5px;
    }

    .detail-value {
        color: var(--text);
        font-size: 14px;
        font-weight: 700;
    }

    .payment-amount {
        background: #FFF4D6;
        border: 1px solid #F4B942;
        border-left: 5px solid #F4B942;
        border-radius: 11px;
        padding: 20px;
        margin-top: 18px;
    }

    .payment-amount .amount {
        color: var(--navy);
        font-size: 30px;
        font-weight: 800;
        margin-top: 5px;
    }

    .qris-section {
        text-align: center;
        padding: 30px 20px;
        border: 1px solid #E8ECF2;
        border-top: 4px solid var(--navy);
        border-radius: 12px;
        background: white;
    }

    .qris-placeholder {
        width: fit-content;
        max-width: 100%;
        margin: 20px auto 14px;
        padding: 10px;
        border: 1px solid var(--border);
        border-radius: 12px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #FFFBF0;
    }

    .qris-placeholder img {
    display: block;
    width: 280px;
    max-width: 100%;
    height: auto;
    border-radius: 6px;
    }

    .qris-placeholder i {
        color: var(--navy);
        width: 48px;
        height: 48px;
        margin-bottom: 12px;
    }

    .upload-box {
        background: #F7F8FA;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 20px;
    }

    .upload-box label {
        font-size: 13px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 10px;
    }

    .upload-box input {
        font-size: 13px;
    }

    .payment-info {
        background: #EEF3F8;
        border-radius: 9px;
        padding: 13px 15px;
        color: #52657D;
        font-size: 12px;
        line-height: 1.6;
        margin-top: 18px;
    }

    .btn-payment {
        background: var(--navy);
        color: white;
        border: none;
        border-radius: 9px;
        padding: 13px 20px;
        font-size: 14px;
        font-weight: 700;
        transition: 0.2s;
    }

    .btn-payment:hover {
        background: var(--navy-dark);
        color: var(--gold);
    }

    .btn-back {
        color: var(--navy);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-back:hover {
        color: #B88A26;
    }

    .payment-steps {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    padding: 18px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 12px;
}

    .payment-step {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--muted);
        font-size: 12px;
        font-weight: 700;
    }

    .payment-step span {
        width: 29px;
        height: 29px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--gold);
        color: var(--navy);
        font-weight: 800;
    }

    .payment-step.active {
        color: var(--navy);
    }

    .step-line {
        width: 35px;
        height: 2px;
        background: var(--gold);
    }

    @media (max-width: 576px) {
        .payment-steps {
            gap: 7px;
        }

        .payment-step {
            flex-direction: column;
            text-align: center;
            font-size: 10px;
        }

        .step-line {
            width: 15px;
        }
    }

    @media (max-width: 768px) {
        .payment-card {
            padding: 20px;
        }

        .payment-header h2 {
            font-size: 23px;
        }
    }
</style>
@endpush

@section('content')
<div class="payment-page">

    <div class="payment-header">
        <div class="payment-eyebrow">PEMBAYARAN</div>
        <h2>Pembayaran Turnamen</h2>
        <p>Selesaikan pembayaran untuk melanjutkan proses keikutsertaan turnamenmu.</p>
    </div>

    <div class="payment-steps mb-4">
    <div class="payment-step active">
        <span>1</span>
        <small>Detail Pembayaran</small>
    </div>

    <div class="step-line"></div>

    <div class="payment-step active">
        <span>2</span>
        <small>Scan QRIS</small>
    </div>

    <div class="step-line"></div>

    <div class="payment-step active">
        <span>3</span>
        <small>Upload Bukti</small>
    </div>
</div>

    <div class="payment-card">

        <div class="payment-section-title">
            Detail Pembayaran
        </div>

        <div class="payment-detail">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="detail-label">Nama Turnamen</div>
                    <div class="detail-value">
                        {{ $pendaftaran->turnamen->nama_turnamen }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Nama Tim / Peserta</div>
                    <div class="detail-value">
                        {{ $pendaftaran->nama_tim ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="payment-amount">
                <div class="detail-label">TOTAL PEMBAYARAN</div>
                <div class="amount">
                    Rp {{ number_format($pendaftaran->turnamen->biaya_pendaftaran, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="payment-section-title mt-4">
            Pembayaran QRIS
        </div>

        <div class="qris-section">
            <div class="fw-bold" style="color: var(--navy);">
                Scan QRIS untuk melakukan pembayaran
            </div>

            <div class="qris-placeholder">
            <img src="{{ asset('images/qris archamp.jpeg') }}"
                alt="QRIS Pembayaran ArChamp">
            </div>

            <small class="text-muted">
                Pastikan nominal pembayaran sesuai dengan jumlah yang tertera.
            </small>
        </div>

        <form action="{{ route('pembayaran.store', $pendaftaran->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="mt-4">

            @csrf

            <div class="payment-section-title">
                Upload Bukti Pembayaran
            </div>

            <div class="upload-box">
                <label for="bukti_pembayaran">
                    Bukti Transfer
                </label>

                <input type="file"
                       name="bukti_pembayaran"
                       id="bukti_pembayaran"
                       class="form-control @error('bukti_pembayaran') is-invalid @enderror"
                       accept="image/jpeg,image/png"
                       required>

                @error('bukti_pembayaran')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted d-block mt-2">
                    Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                </small>
            </div>

            <div class="payment-info">
                <i data-lucide="info"
                   style="width: 14px; height: 14px; display: inline-block; vertical-align: middle;"></i>
                Pastikan bukti pembayaran yang diunggah jelas dan dapat dibaca.
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
                <a href="{{ route('pendaftaran.index') }}" class="btn-back">
                    Kembali ke Pendaftaran
                </a>

                <button type="submit" class="btn-payment">
                    Kirim Bukti Pembayaran
                    <i data-lucide="arrow-right"
                       style="width: 16px; height: 16px; display: inline-block; vertical-align: middle; margin-left: 5px;"></i>
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
