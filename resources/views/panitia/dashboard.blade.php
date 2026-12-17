
@extends('layouts.app')

@section('title', 'Dashboard Panitia - ARCHAMP')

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

    .quick-access {
        background: white;
        border: 1px solid #E8ECF2;
        border-radius: 13px;
        padding: 25px;
    }

    .quick-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .quick-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px;
        border: 1px solid #E8ECF2;
        border-radius: 10px;
        transition: 0.2s;
    }

    .quick-item:hover {
        background: #F7F9FC;
        border-color: #F4B942;
    }

    .quick-icon {
        font-size: 19px;
    }

    .quick-item span:last-child {
        color: #17365D;
        font-size: 12px;
        font-weight: 700;
    }

    @media (max-width: 900px) {
        .dashboard-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .dashboard-grid,
        .quick-list {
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

        {{-- HEADER --}}
    <div class="dashboard-heading">
        <div>
            <h1>Dashboard</h1>
                        <p>Kelola dan pantau penyelenggaraan turnamen ARCHAMP.</p>
        </div>


        <div class="welcome-badge">
            ADMINISTRATOR
        </div>
    </div>

    {{-- WELCOME BANNER --}}
    <section class="welcome-banner">
        <h2>
<<<<<<< HEAD
            Halo, {{ optional(Auth::user())->nama ?? 'Panitia' }}! 👋
=======
            Halo, {{ optional(Auth::user())->nama ?? 'Panitia' }}!
>>>>>>> origin/fitur/anggota-3
        </h2>

        <p>
            Selamat datang di dashboard ARCHAMP.
            Mulai kelola kompetisi, atur jadwal pertandingan,
            dan pantau hasil turnamen melalui halaman ini.
        </p>
    </section>

    {{-- MAIN MENU --}}
    <h2 class="dashboard-section-title">
        Menu Pengelolaan
    </h2>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <div class="card-icon">
                <i data-lucide="gamepad2"></i>
            </div>
            <h3>Kelola Game</h3>
            <p>
                Kelola informasi game yang digunakan
                dalam penyelenggaraan kompetisi.
            </p>
            <a href="{{ route('games.index') }}" class="card-link">Kelola Game →</a>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i data-lucide="swords"></i>
            </div>
            <h3>Kategori Kompetisi</h3>
            <p>
                Atur kategori, tipe peserta, dan
                jumlah anggota dalam kompetisi.
            </p>
            <a href="{{ route('kategori-kompetisi.index') }}"
               class="card-link">
                Kelola Kategori →
            </a>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i data-lucide="list-checks"></i>
            </div>
            <h3>Verifikasi Pendaftaran</h3>
            <p>
                Periksa dan kelola pendaftaran
                peserta yang mengikuti kompetisi.
            </p>
            <a href="{{ route('verifikasi-pendaftaran.index') }}" class="card-link">Lihat Pendaftaran →</a>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i data-lucide="trophy"></i>
            </div>
            <h3>Kelola Turnamen</h3>
            <p>
                Atur informasi dan pengelolaan
                turnamen e-sports.
            </p>
            <a href="{{route('turnamen.index')}}" class="card-link">Kelola Turnamen →</a>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i data-lucide="calendar"></i>
            </div>
            <h3>Jadwal Pertandingan</h3>
            <p>
                Atur jadwal dan informasi
                pertandingan setiap turnamen.
            </p>
            <a href="#" class="card-link">Kelola Jadwal →</a>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i data-lucide="flag"></i>
            </div>
            <h3>Hasil Pertandingan</h3>
            <p>
                Kelola hasil pertandingan dan
                informasi perkembangan kompetisi.
            </p>
            <a href="#" class="card-link">Kelola Hasil →</a>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i data-lucide="file-text"></i>
            </div>
            <h3>Laporan Rekapitulasi</h3>
            <p>
                Buat Laporan Rekapitulasi Hasil Pertandingan
            </p>
            <a href="{{ route('laporan.index') }}" class="card-link">Lihat Laporan →</a>
        </div>

    </div>

    {{-- QUICK ACCESS --}}
    <section class="quick-access">

        <h2 class="dashboard-section-title">
            Akses Cepat
        </h2>

        <div class="quick-list">

            <a href="{{ route('kategori-kompetisi.index') }}"
               class="quick-item">
                <span class="quick-icon">
                    <i data-lucide="swords"></i>
                </span>
                <span>Kategori Kompetisi</span>
            </a>

            <a href="{{ route('turnamen.index') }}" class="quick-item">
                <span class="quick-icon">
                    <i data-lucide="trophy"></i>
                </span>
                <span>Jadwal Pertandingan</span>
            </a>

            <a href="{{ route('laporan.index') }}" class="quick-item">
                <span class="quick-icon">
                    <i data-lucide="file-bar-chart"></i>
                </span>
                <span>Hasil Pertandingan</span>
            </a>

            <a href="{{ route('games.index') }}" class="quick-item">
                <span class="quick-icon">
                    <i data-lucide="gamepad-2"></i>
                </span>
                <span>Kelola Game</span>
            </a>

        </div>

    </section>

</div>

@endsection
