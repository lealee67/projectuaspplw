@extends('layouts.app')

@section('title', 'Dashboard Peserta - ARCHAMP')

@push('styles')
<style>
    .dashboard-container {
        max-width: 1250px;
        margin: 0 auto;
    }

    .dashboard-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 30px;
    }

    .dashboard-heading h1 {
        color: #17365D;
        font-size: 27px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .dashboard-heading p {
        color: #7B8798;
        font-size: 13px;
    }

    .welcome-badge {
        background: #FFF4D9;
        color: #A87512;
        padding: 10px 16px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .welcome-banner {
        background: linear-gradient(120deg, #17365D, #244C78);
        padding: 32px;
        border-radius: 15px;
        color: white;
        margin-bottom: 35px;
    }

    .welcome-banner h2 {
        font-size: 23px;
        margin-bottom: 10px;
    }

    .welcome-banner p {
        color: #DCE6F1;
        font-size: 13px;
        line-height: 1.8;
        max-width: 650px;
    }

    .dashboard-section-title {
        color: #17365D;
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 38px;
    }

    .dashboard-card {
        background: white;
        border: 1px solid #E8ECF2;
        padding: 24px;
        border-radius: 13px;
        transition: 0.25s;
    }

    .dashboard-card:hover {
        transform: translateY(-4px);
        border-color: #F4B942;
        box-shadow: 0 10px 25px rgba(23,54,93,0.06);
    }

    .card-icon {
        width: 48px;
        height: 48px;
        background: #FFF5DF;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 23px;
        margin-bottom: 18px;
    }

    .dashboard-card h3 {
        font-size: 15px;
        color: #17365D;
        margin-bottom: 9px;
    }

    .dashboard-card p {
        font-size: 12px;
        line-height: 1.8;
        color: #7B8798;
        min-height: 43px;
        margin-bottom: 17px;
    }

    .card-link {
        color: #B78319;
        font-size: 12px;
        font-weight: 800;
    }

    .card-link:hover {
        color: #17365D;
    }

    .participant-info {
        background: #EDF2F8;
        border-radius: 13px;
        padding: 25px;
        margin-bottom: 20px;
    }

    .participant-info h2 {
        color: #17365D;
        font-size: 17px;
        margin-bottom: 10px;
    }

    .participant-info p {
        color: #65748A;
        font-size: 13px;
        line-height: 1.8;
    }

    @media (max-width: 900px) {
        .dashboard-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .welcome-banner {
            padding: 25px 20px;
        }

        .dashboard-heading h1 {
            font-size: 22px;
        }
    }
</style>
@endpush

@section('content')

<div class="dashboard-container">

<div class="dashboard-heading">
    <div>
        <h1>Dashboard</h1>
        <p>Pantau turnamen dan aktivitas kompetisi kamu di ARCHAMP.</p>
    </div>
</div>

    {{-- WELCOME BANNER --}}
    <section class="welcome-banner">
        <h2>
            Halo, {{ optional(Auth::user())->nama ?? 'Peserta' }}!
        </h2>

        <p>
            Selamat datang di ARCHAMP!
            Temukan turnamen e-sports yang menarik,
            pantau status pendaftaran, dan ikuti perkembangan
            pertandinganmu melalui dashboard ini.
        </p>
    </section>

    {{-- MENU PESERTA --}}
    <h2 class="dashboard-section-title">
        Menu Peserta
    </h2>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <div class="card-icon">
                <i data-lucide="trophy"></i>
            </div>
            <h3>Lihat Turnamen</h3>
            <p>
                Temukan berbagai turnamen e-sports
                dan informasi kompetisi yang tersedia.
            </p>
            <a href="{{ route('kompetisi.index') }}" class="card-link">
                Lihat Turnamen →
            </a>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i data-lucide="clipboard-list"></i>
            </div>
            <h3>Pendaftaran Saya</h3>
            <p>
                Pantau informasi dan status pendaftaran
                turnamen yang kamu ikuti.
            </p>
            <a href="{{ route('pendaftaran.index') }}" class="card-link">
                Lihat Pendaftaran →
            </a>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i data-lucide="calendar"></i>
            </div>
            <h3>Jadwal Pertandingan</h3>
            <p>
                Lihat jadwal pertandingan dan
                informasi waktu kompetisi.
            </p>
            <a href="{{ route('jadwal-pertandingan.index') }}" class="card-link">
                Lihat Jadwal →
            </a>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i data-lucide="flag"></i>
            </div>
            <h3>Hasil Pertandingan</h3>
            <p>
                Pantau hasil pertandingan dan
                perkembangan kompetisi.
            </p>
            <a href="{{ route('peserta.hasil.index') }}" class="card-link">
                Lihat Hasil →
            </a>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i data-lucide="gamepad2"></i>
            </div>
            <h3>Daftar Game</h3>
            <p>
                Lihat daftar game yang dipertandingkan
                dalam berbagai turnamen e-sports.
            </p>
            <a href="{{ route('peserta.games.index') }}" class="card-link">
                Lihat Games →
            </a>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i data-lucide="swords"></i>
            </div>
            <h3>Kategori Kompetisi</h3>
            <p>
                Lihat berbagai kategori kompetisi
                yang tersedia dalam platform ini.
            </p>
            <a href="{{ route('peserta.kategori.index') }}" class="card-link">
                Lihat Kategori →
            </a>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i data-lucide="award"></i>
            </div>
            <h3>Daftar Juara</h3>
            <p>
                Lihat informasi pemenang dan
                peringkat dari turnamen yang telah selesai.
            </p>
            <a href="{{ route('peserta.penetapan-juara.index') }}" class="card-link">
                Lihat Daftar Juara →
            </a>
        </div>

    </div>

    {{-- INFORMATION --}}
    <section class="participant-info">
        <h2>Siap Bertanding?</h2>
        <p>
            Jelajahi turnamen yang tersedia dan persiapkan
            tim kamu untuk mengikuti kompetisi bersama ARCHAMP.
        </p>
    </section>

</div>

@endsection
