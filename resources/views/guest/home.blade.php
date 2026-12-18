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
        padding: 55px 40px 60px;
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
        margin: 0 auto;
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
        display: block;
        background: white;
        border: 1px solid #E8ECF2;
        border-radius: 14px;
        padding: 30px 25px;
        text-align: left;
        text-decoration: none;
        color: inherit;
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
        margin-bottom: 20px;
    }

    .feature-icon svg {
    width: 25px;
    height: 25px;
    stroke: #17365D;
    stroke-width: 1.8;
    fill: none;
    stroke-linecap: round;
    stroke-linejoin: round;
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
            padding: 45px 22px;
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
            Temukan Turnamenmu,<br>
            <span>Raih Kemenangan.</span>
        </h1>

        <p>
            ARCHAMP merupakan platform informasi turnamen e-sports
    yang memudahkan kamu menemukan kompetisi, melihat jadwal
    pertandingan, dan mengikuti hasil pertandingan dalam satu tempat.
        </p>

        <br>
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
            JELAJAHI ARCHAMP
        </div>

        <h2>Temukan Informasi Kompetisi</h2>

        <p class="section-description">
            Dapatkan informasi seputar turnamen e-sports,
        jadwal pertandingan, dan hasil kompetisi dengan mudah.
        </p>

    </section>


<div class="feature-grid">

    {{-- KARTU TURNAMEN --}}
    <a href="{{ route('guest.turnamen') }}" class="feature-card">
        <div class="feature-icon">
            <svg viewBox="0 0 24 24">
                <path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/>
                <path d="M8 6H5v2a4 4 0 0 0 4 4"/>
                <path d="M16 6h3v2a4 4 0 0 1-4 4"/>
                <path d="M12 13v4"/>
                <path d="M9 17h6"/>
                <path d="M8 21h8"/>
            </svg>
        </div>

        <h3>Jelajahi Turnamen</h3>
        <p>
            Temukan berbagai turnamen e-sports dan informasi
            kompetisi yang sedang atau akan berlangsung.
        </p>
    </a>

    {{-- KARTU JADWAL --}}
    <a href="{{ route('guest.jadwal') }}" class="feature-card">
        <div class="feature-icon">
            <svg viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="16" rx="2"/>
                <path d="M16 3v4M8 3v4M3 10h18"/>
                <path d="M8 14h2M14 14h2M8 17h2"/>
            </svg>
        </div>

        <h3>Jadwal Pertandingan</h3>
        <p>
            Lihat jadwal pertandingan agar kamu tidak
            melewatkan keseruan setiap kompetisi.
        </p>
    </a>

    {{-- KARTU HASIL --}}
    <a href="{{ route('guest.hasil') }}" class="feature-card">
        <div class="feature-icon">
            <svg viewBox="0 0 24 24">
                <path d="M4 19V5"/>
                <path d="M4 19h17"/>
                <rect x="7" y="11" width="3" height="5" rx="1"/>
                <rect x="13" y="7" width="3" height="9" rx="1"/>
                <rect x="19" y="3" width="3" height="13" rx="1"/>
            </svg>
        </div>

        <h3>Hasil Pertandingan</h3>
        <p>
            Ketahui hasil pertandingan dan pantau perkembangan
            kompetisi dari setiap turnamen.
        </p>
    </a>

</div>

    {{-- ABOUT SECTION --}}
    <section class="about-section" id="tentang">

        <div class="section-label">
            ABOUT ARCHAMP
        </div>

        <h2>Tentang ARCHAMP</h2>

        <p>
            ARCHAMP hadir sebagai platform informasi dan pengelolaan
            turnamen e-sports. Melalui ARCHAMP, pengunjung dapat
            menemukan informasi kompetisi, peserta dapat memantau
            jadwal pertandingan, dan panitia dapat menyelenggarakan
            turnamen dengan lebih terstruktur.
        </p>

    </section>


    {{-- FOOTER --}}
    <footer class="home-footer">
        ┬® {{ date('Y') }} ARCHAMP. All Rights Reserved.
    </footer>

</div>

@endsection
