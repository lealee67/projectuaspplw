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

    /* GAME GRID */

    .game-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 35px;
    }

    .game-card {
        background: white;
        border: 1px solid #E8ECF2;
        border-radius: 14px;
        overflow: hidden;
        transition: 0.25s;
        text-align: left;
    }

    .game-card:hover {
        transform: translateY(-5px);
        border-color: #F4B942;
        box-shadow: 0 12px 30px rgba(23,54,93,0.07);
    }

    .game-thumb {
        width: 100%;
        height: 150px;
        object-fit: cover;
        background: #EDF2F8;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #17365D;
    }

    .game-body {
        padding: 18px 20px;
    }

    .game-genre {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        color: #C18A1D;
        background: #FFF5DE;
        padding: 4px 10px;
        border-radius: 20px;
        margin-bottom: 8px;
    }

    .game-body h3 {
        color: #17365D;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .game-body p {
        color: #7B8798;
        font-size: 12px;
        line-height: 1.6;
    }

    /* KATEGORI KOMPETISI */

    .category-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 35px;
    }

    .category-card {
        background: white;
        border: 1px solid #E8ECF2;
        border-left: 4px solid #F4B942;
        border-radius: 12px;
        padding: 22px 24px;
        text-align: left;
        transition: 0.25s;
    }

    .category-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(23,54,93,0.06);
    }

    .category-badge {
        font-size: 11px;
        font-weight: 700;
        color: #244C78;
        background: #EDF2F8;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-block;
        margin-bottom: 10px;
    }

    .category-card h3 {
        color: #17365D;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .category-card p {
        color: #7B8798;
        font-size: 13px;
        line-height: 1.7;
    }

    /* TURNAMEN CARDS */

    .tournament-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        margin-top: 35px;
    }

    .tournament-card {
        background: white;
        border: 1px solid #E8ECF2;
        border-radius: 14px;
        padding: 25px;
        text-align: left;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: 0.25s;
    }

    .tournament-card:hover {
        transform: translateY(-5px);
        border-color: #17365D;
        box-shadow: 0 12px 30px rgba(23,54,93,0.08);
    }

    .tournament-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .tournament-game {
        font-size: 11px;
        font-weight: 700;
        color: #17365D;
        background: #EDF2F8;
        padding: 5px 11px;
        border-radius: 20px;
    }

    .tournament-status {
        font-size: 11px;
        font-weight: 700;
        padding: 5px 11px;
        border-radius: 20px;
    }

    .status-open {
        background: #E6F7ED;
        color: #1B7A43;
    }

    .status-ongoing {
        background: #FFF5DE;
        color: #C18A1D;
    }

    .status-finished {
        background: #F1F3F6;
        color: #65748A;
    }

    .tournament-card h3 {
        color: #17365D;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 12px;
        line-height: 1.4;
    }

    .tournament-meta {
        list-style: none;
        padding: 0;
        margin: 0 0 20px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        font-size: 13px;
        color: #65748A;
    }

    .tournament-meta li {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .tournament-meta i {
        width: 15px;
        height: 15px;
        color: #C18A1D;
    }

    .tournament-btn {
        display: block;
        text-align: center;
        background: #17365D;
        color: white;
        padding: 11px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.2s;
    }

    .tournament-btn:hover {
        background: #244C78;
    }

    .empty-state {
        grid-column: 1 / -1;
        background: #F8FAFC;
        border: 1px dashed #CBD5E1;
        border-radius: 12px;
        padding: 35px 20px;
        text-align: center;
        color: #7B8798;
        font-size: 14px;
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

    @media (max-width: 992px) {
        .game-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .category-grid,
        .tournament-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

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


    {{-- DAFTAR GAME SECTION --}}
    <section class="home-section" id="games">

        <div class="section-label">
            SUPPORTED GAMES
        </div>

        <h2>Daftar Game E-Sports</h2>

        <p class="section-description">
            Cabang game kompetitif yang tersedia dan dipertandingkan di platform ARCHAMP.
        </p>

    </section>

    <div class="game-grid">
        @forelse ($games as $game)
            <div class="game-card">
                @if (!empty($game->image))
                    <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->name }}" class="game-thumb">
                @else
                    <div class="game-thumb">
                        <i data-lucide="gamepad-2" style="width: 36px; height: 36px;"></i>
                    </div>
                @endif

                <div class="game-body">
                    <span class="game-genre">{{ $game->genre ?? 'Esports' }}</span>
                    <h3>{{ $game->nama_game ?? $game->name }}</h3>
                    <p>{{ Str::limit($game->deskripsi ?? $game->description ?? 'Kompetisi resmi untuk cabang game ini.', 85) }}</p>
                </div>
            </div>
        @empty
            <div class="empty-state">
                Belum ada data game yang ditambahkan.
            </div>
        @endforelse
    </div>


    {{-- KATEGORI KOMPETISI SECTION --}}
    <section class="home-section" id="kategori">

        <div class="section-label">
            COMPETITION CATEGORIES
        </div>

        <h2>Kategori Kompetisi</h2>

        <p class="section-description">
            Format dan tingkatan kompetisi yang dapat diikuti oleh tim maupun pemain individu.
        </p>

    </section>

    <div class="category-grid">
        @forelse ($categories ?? [] as $category)
            <div class="category-card">
                <span class="category-badge">
                    {{ $category->game->nama_game ?? ($category->game->name ?? 'Semua Game') }}
                </span>
                <h3>{{ $category->nama_kategori ?? ($category->name ?? 'Kategori Kompetisi') }}</h3>
                <p>{{ $category->deskripsi ?? ($category->description ?? 'Kategori pertandingan resmi dengan sistem kompetisi terstruktur.') }}</p>
            </div>
        @empty
            <div class="empty-state">
                Belum ada data kategori kompetisi yang tersedia.
            </div>
        @endforelse
    </div>


    {{-- DATA TURNAMEN SECTION --}}
    <section class="home-section" id="turnamen">

        <div class="section-label">
            TOURNAMENTS
        </div>

        <h2>Daftar Turnamen</h2>

        <p class="section-description">
            Informasi turnamen aktif, jadwal pelaksanaan, dan detail kompetisi yang sedang berlangsung.
        </p>

    </section>

    <div class="tournament-grid">
        @forelse ($tournaments ?? [] as $tournament)
            <div class="tournament-card">
                <div>
                    <div class="tournament-header">
                        <span class="tournament-game">
                            {{ $tournament->kategoriKompetisi->game->nama_game ?? ($tournament->kategoriKompetisi->game->name ?? 'Esports') }}
                        </span>

                        @php
                            $status = strtolower($tournament->status ?? 'dibuka');
                            $statusClass = match($status) {
                                'dibuka' => 'status-open',
                                'berlangsung' => 'status-ongoing',
                                default => 'status-finished',
                            };
                        @endphp
                        <span class="tournament-status {{ $statusClass }}">
                            {{ ucfirst($tournament->status ?? 'Dibuka') }}
                        </span>
                    </div>

                    <h3>{{ $tournament->nama_turnamen }}</h3>

                    <ul class="tournament-meta">
                        <li>
                            <i data-lucide="layers"></i>
                            <span>
                                Kategori:
                                <strong>
                                    {{ $tournament->kategoriKompetisi->nama_kategori ?? ($tournament->kategoriKompetisi->name ?? '-') }}
                                </strong>
                            </span>
                        </li>

                        @if ($tournament->tanggal_mulai)
                            <li>
                                <i data-lucide="calendar"></i>
                                <span>Mulai: {{ $tournament->tanggal_mulai->translatedFormat('d M Y') }}</span>
                            </li>
                        @endif

                        @if (!is_null($tournament->kuota_peserta))
                            <li>
                                <i data-lucide="users"></i>
                                <span>Kuota: <strong>{{ $tournament->kuota_peserta }} Peserta</strong></span>
                            </li>
                        @endif

                        @if (!is_null($tournament->biaya_pendaftaran))
                            <li>
                                <i data-lucide="ticket"></i>
                                <span>
                                    Biaya:
                                    <strong>
                                        {{ (float) $tournament->biaya_pendaftaran == 0
                                            ? 'Gratis'
                                            : 'Rp ' . number_format($tournament->biaya_pendaftaran, 0, ',', '.') }}
                                    </strong>
                                </span>
                            </li>
                        @endif
                    </ul>
                </div>

                <a href="{{ route('turnamen.index') }}" class="tournament-btn">
                    Lihat Detail & Jadwal
                </a>
            </div>
        @empty
            <div class="empty-state">
                Belum ada turnamen yang dipublikasikan saat ini.
            </div>
        @endforelse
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
