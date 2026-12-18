@extends('layouts.app')

@section('title', 'Beranda - ARCHAMP')

@push('styles')
<style>
    /* LANDING PAGE */

    .home-container {
        max-width: 1250px;
        margin: 0 auto;
    }

    /* HERO */

    .home-hero {
        background: linear-gradient(120deg, #17365D, #244C78);
        color: white;
        padding: 85px 40px;
        border-radius: 18px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .hero-label {
        display: inline-block;
        background: rgba(244, 185, 66, 0.15);
        color: #F4B942;
        padding: 9px 18px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 22px;
    }

    .home-hero h1 {
        font-size: clamp(30px, 4vw, 48px);
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
    }

    .home-hero h1 span {
        color: #F4B942;
    }

    .home-hero p {
        max-width: 680px;
        margin: 0 auto 32px;
        font-size: 15px;
        line-height: 1.8;
        color: #E1E9F2;
    }

    .hero-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .home-btn {
        display: inline-block;
        padding: 14px 25px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        transition: 0.25s;
        text-decoration: none;
    }

    .home-btn-primary {
        background: #F4B942;
        color: #17365D;
    }

    .home-btn-primary:hover {
        background: #FFD16F;
        transform: translateY(-3px);
    }

    .home-btn-secondary {
        border: 1px solid rgba(255,255,255,0.5);
        color: white;
    }

    .home-btn-secondary:hover {
        background: rgba(255,255,255,0.12);
    }

    /* SECTION TITLE */

    .home-section {
        padding: 75px 10px 15px;
        text-align: center;
    }

    .section-label {
        color: #C18A1D;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        margin-bottom: 12px;
        text-transform: uppercase;
    }

    .home-section h2 {
        color: #17365D;
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .section-description {
        color: #7B8798;
        font-size: 14px;
        line-height: 1.8;
        max-width: 650px;
        margin: 0 auto;
    }

    /* FEATURE CARDS */

    .feature-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        margin-top: 35px;
    }

    .feature-card {
        background: white;
        border: 1px solid #E8ECF2;
        border-radius: 14px;
        padding: 30px 25px;
        text-align: left;
        transition: 0.25s;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        border-color: #F4B942;
        box-shadow: 0 12px 30px rgba(23,54,93,0.07);
    }

    .feature-icon {
        width: 48px;
        height: 48px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #FFF5DE;
        color: #C18A1D;
        border-radius: 12px;
        font-size: 23px;
        margin-bottom: 20px;
    }

    .feature-card h3 {
        color: #17365D;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .feature-card p {
        color: #7B8798;
        font-size: 13px;
        line-height: 1.8;
    }

    /* ABOUT */

    .about-section {
        margin-top: 75px;
        padding: 45px 35px;
        background: #EDF2F8;
        border-radius: 16px;
        text-align: center;
    }

    .about-section h2 {
        color: #17365D;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 15px;
    }

    .about-section p {
        max-width: 750px;
        margin: auto;
        color: #65748A;
        font-size: 14px;
        line-height: 1.9;
    }

    /* FOOTER */

    .home-footer {
        text-align: center;
        padding: 40px 10px 15px;
        color: #8A95A5;
        font-size: 12px;
    }

    /* RESPONSIVE */

    @media (max-width: 768px) {
        .home-hero {
            padding: 60px 22px;
        }

        .home-hero p {
            font-size: 13px;
        }

        .home-section {
            padding-top: 55px;
        }

        .home-section h2 {
            font-size: 23px;
        }

        .feature-grid,
        .game-grid,
        .category-grid,
        .tournament-grid {
            grid-template-columns: 1fr;
        }

        .about-section {
            margin-top: 50px;
            padding: 35px 20px;
        }
    }
</style>
@endpush

@section('content')

<div class="home-container">

    {{-- HERO SECTION --}}
    <section class="home-hero">

        <div class="hero-label">
            ESPORTS TOURNAMENT MANAGEMENT
        </div>

        <h1>
            Manage Your Tournament,<br>
            <span>Win the Competition.</span>
        </h1>

        <p>
            ARCHAMP merupakan platform manajemen turnamen
            e-sports yang membantu mengelola kompetisi,
            kategori pertandingan, jadwal, hingga hasil
            pertandingan dalam satu tempat.
        </p>

        <div class="hero-actions">
            <a href="{{ route('turnamen.index') }}" class="home-btn home-btn-primary">
                Lihat Turnamen &nbsp; →
            </a>

            <a href="{{ route('games.index') }}" class="home-btn home-btn-secondary">
                Daftar Game
            </a>
        </div>

    </section>


    {{-- FEATURE SECTION --}}
    <section class="home-section" id="fitur">

        <div class="section-label">
            FITUR ARCHAMP
        </div>

        <h2>Kelola Turnamen Lebih Mudah</h2>

        <p class="section-description">
            Semua kebutuhan pengelolaan kompetisi e-sports
            dapat dilakukan secara lebih terstruktur melalui
            satu platform.
        </p>

    </section>

    <div class="feature-grid">

        <div class="feature-card">
            <div class="feature-icon">🏆</div>

            <h3>Manajemen Kompetisi</h3>

            <p>
                Kelola kategori kompetisi dan informasi
                turnamen agar penyelenggaraan pertandingan
                menjadi lebih terorganisir.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📅</div>

            <h3>Jadwal Pertandingan</h3>

            <p>
                Atur dan pantau jadwal pertandingan
                sehingga peserta dapat mengetahui
                informasi waktu kompetisi.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📊</div>

            <h3>Hasil Pertandingan</h3>

            <p>
                Informasikan hasil pertandingan agar
                perkembangan kompetisi dapat dipantau
                dengan lebih mudah.
            </p>
        </div>

    </div>

    {{-- ABOUT SECTION --}}
    <section class="about-section" id="tentang">

        <div class="section-label">
            ABOUT ARCHAMP
        </div>

        <h2>Tentang ARCHAMP</h2>

        <p>
            ARCHAMP hadir sebagai platform untuk mendukung
            pengelolaan turnamen e-sports. Dengan sistem
            pengelolaan yang terstruktur, ARCHAMP membantu
            panitia dalam mengatur kompetisi dan memudahkan
            peserta memperoleh informasi pertandingan.
        </p>

    </section>


    {{-- FOOTER --}}
    <footer class="home-footer">
        © {{ date('Y') }} ARCHAMP. All Rights Reserved.
    </footer>

</div>

@endsection
