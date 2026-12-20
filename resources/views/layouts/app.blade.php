
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'ARCHAMP'))</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #17365D;
            --navy-dark: #102946;
            --gold: #F4B942;
            --cream: #F7F8FA;
            --white: #FFFFFF;
            --text: #253247;
            --muted: #7B8798;
            --border: #E8ECF2;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }


        /* NAVBAR GUEST */
        .guest-navbar {
            height: 76px;
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
            border-bottom: 1px solid var(--border);
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 2px;
            color: var(--navy);
        }

        .brand span {
            color: var(--gold);
        }

        .guest-menu {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .guest-menu a {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            transition: 0.2s;
        }

        .guest-menu a:hover {
            color: var(--gold);
        }

        .guest-menu .login-btn {
            color: var(--navy);
        }

        .guest-menu .register-btn {
            background: var(--navy);
            color: white;
            padding: 11px 22px;
            border-radius: 9px;
        }

        .guest-menu .register-btn:hover {
            background: var(--navy-dark);
            color: var(--gold);
        }

        /* AUTHENTICATED LAYOUT */
        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 255px;
            background: var(--navy);
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .sidebar .brand {
            color: white;
            padding: 0 12px 32px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }

        .sidebar-label {
            color: #AAB9CC;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 27px 12px 12px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 9px;
            color: #D7E0EB;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.12);
            color: var(--gold);
        }

        .sidebar-menu a.active {
            border-left: 3px solid var(--gold);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.12);
        }

        .logout-btn {
            width: 100%;
            background: transparent;
            border: none;
            color: #D7E0EB;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
            padding: 12px;
            cursor: pointer;
            border-radius: 9px;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.12);
            color: var(--gold);
        }

        /* MAIN CONTENT */
        .main-wrapper {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 35px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: #EEF2F8;
            color: var(--navy);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .user-name {
            font-size: 13px;
            font-weight: 700;
        }

        .user-role {
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
            text-transform: capitalize;
        }

        main {
            padding: 35px;
        }

        .guest-main {
            min-height: calc(100vh - 76px);
        }


        /* RESPONSIVE */

        @media (max-width: 768px) {
            .guest-navbar {
                height: auto;
                padding: 18px 5%;
                flex-direction: column;
                gap: 18px;
            }

            .guest-menu {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 15px;
            }

            .guest-menu a {
                font-size: 12px;
            }

            .app-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .sidebar .brand {
                padding-bottom: 15px;
            }

            .sidebar-label {
                padding-top: 15px;
            }

            .sidebar-menu {
                flex-direction: row;
                flex-wrap: wrap;
            }

/* TOMBOL SIDEBAR */
.topbar {
    justify-content: space-between;
}

.sidebar-toggle {
    border: none;
    background: transparent;
    color: var(--navy);
    font-size: 24px;
    cursor: pointer;
    padding: 8px;
}

/* SIDEBAR DESKTOP */
.sidebar {
    transition: width 0.3s ease, padding 0.3s ease;
    overflow-x: hidden;
}

.app-layout.sidebar-collapsed .sidebar {
    width: 0;
    padding-left: 0;
    padding-right: 0;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .guest-navbar {
        height: auto;
        padding: 18px 5%;
        flex-direction: column;
        gap: 18px;
    }

    .guest-menu {
        width: 100%;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .guest-menu a {
        font-size: 12px;
    }

    .app-layout {
        flex-direction: row;
    }

    .sidebar {
        position: relative;
        width: 255px;
        min-width: 0;
        flex-shrink: 0;
        transform: none;
        transition: width 0.3s ease, padding 0.3s ease;
        overflow-y: auto;
    }

    .app-layout.sidebar-collapsed .sidebar {
        width: 0;
        padding-left: 0;
        padding-right: 0;
    }

    .main-wrapper {
        flex: 1;
        width: 0;
        min-width: 0;
    }

    .topbar {
        height: 65px;
        padding: 0 18px;
    }

    main {
        padding: 20px 16px;
    }
}

    </style>

    @stack('styles')
</head>

<body>

@php
    $role = strtolower((string) session('user_role'));
    $isPanitia = $role === 'panitia';
@endphp

@guest

    <nav class="guest-navbar">
        <a href="/" class="brand">ARCHAMP<span>.</span></a>

        <div class="guest-menu">
            <a href="/">Beranda</a>
            <a href="{{ route('guest.games') }}">Games</a>
            <a href="{{ route('guest.turnamen') }}">Turnamen</a>
            <a href="/#fitur">Fitur</a>
            <a href="/#tentang">Tentang</a>

            @if (Route::has('login'))
               <a href="{{ route('login') }}" class="login-btn">Masuk</a>
            @endif

            @if (Route::has('register'))
               <a href="{{ route('register') }}" class="register-btn">Daftar</a>
            @endif
        </div>
    </nav>

    <main class="guest-main">
        @yield('content')
    </main>

@else

    <div class="app-layout">

        <aside class="sidebar">

            <a href="/" class="brand">ARCHAMP<span>.</span></a>

            <div class="sidebar-label">MENU UTAMA</div>

            <nav class="sidebar-menu">
            @if($isPanitia)
                <a href="{{ route('panitia.dashboard') }}" class="{{ request()->routeIs('panitia.dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-grid" class="nav-icon"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('games.index') }}" class="{{ request()->routeIs('games.*') ? 'active' : '' }}">
                    <i data-lucide="gamepad-2" class="nav-icon"></i>
                    <span>Kelola Game</span>
                </a>

                <a href="{{ route('kategori-kompetisi.index') }}" class="{{ request()->routeIs('kategori-kompetisi.*') ? 'active' : '' }}">

                    <i data-lucide="swords" class="nav-icon"></i>
                    <span>Kategori Kompetisi</span>
                </a>

                <a href="{{ route('verifikasi-pendaftaran.index') }}" class="{{ request()->routeIs('verifikasi-pendaftaran.*') ? 'active' : '' }}">
                    <i data-lucide="list-checks" class="nav-icon"></i>
                    <span>Verifikasi Pendaftaran</span>
                </a>

                <a href="{{ route('turnamen.index') }}" class="{{ request()->routeIs('turnamen.*') ? 'active' : '' }}">
                    <i data-lucide="trophy" class="nav-icon"></i>
                    <span>Kelola Turnamen</span>
                </a>

                <a href="{{ route('jadwal-pertandingan.index') }}" class="{{ request()->routeIs('jadwal-pertandingan.*') ? 'active' : '' }}">
                    <i data-lucide="calendar" class="nav-icon"></i>
                    <span>Jadwal Pertandingan</span>
                </a>

                <a href="{{ route('hasil-pertandingan.index') }}" class="{{ request()->routeIs('hasil-pertandingan.*') ? 'active' : '' }}">
                    <i data-lucide="flag" class="nav-icon"></i>
                    <span>Hasil Pertandingan</span>
                </a>

                <a href="{{ route('penetapan-juara.index') }}" class="{{ request()->routeIs('penetapan-juara.*') ? 'active' : '' }}">
                    <i data-lucide="award" class="nav-icon"></i>
                    <span>Penetapan Juara</span>
                </a>

                <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                    <i data-lucide="file-bar-chart" class="nav-icon"></i>
                    <span>Laporan Rekapitulasi</span>
                </a>
            @else
                <a href="{{ route('peserta.dashboard') }}" class="{{ request()->routeIs('peserta.dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-grid" class="nav-icon"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('kompetisi.index') }}" class="{{ request()->routeIs('kompetisi.*') ? 'active' : '' }}">
                    <i data-lucide="trophy" class="nav-icon"></i>
                    <span>Turnamen</span>
                </a>

                <a href="{{ route('pendaftaran.index') }}" class="{{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}">
                    <i data-lucide="clipboard-list" class="nav-icon"></i>
                    <span>Pendaftaran Saya</span>
                </a>

               <a href="{{ route('peserta.jadwal.index') }}" class="{{ request()->routeIs('peserta.jadwal.*') ? 'active' : '' }}">
                    <i data-lucide="calendar" class="nav-icon"></i>
                    <span>Jadwal Pertandingan</span>
                </a>

                <a href="{{ route('peserta.hasil.index') }}" class="{{ request()->routeIs('peserta.hasil.*') ? 'active' : '' }}">
                    <i data-lucide="flag" class="nav-icon"></i>
                    <span>Hasil Pertandingan</span>
                </a>

                <a href="{{ route('peserta.games.index') }}" class="{{ request()->routeIs('peserta.games.*') ? 'active' : '' }}">
                    <i data-lucide="gamepad-2" class="nav-icon"></i>
                    <span>Daftar Game</span>
                </a>

                <a href="{{ route('peserta.kategori.index') }}" class="{{ request()->routeIs('peserta.kategori.*') ? 'active' : '' }}">
                    <i data-lucide="swords" class="nav-icon"></i>
                    <span>Kategori Kompetisi</span>
                </a>

                <a href="{{ route('peserta.penetapan-juara.index') }}" class="{{ request()->routeIs('peserta.penetapan-juara.*') ? 'active' : '' }}">
                    <i data-lucide="award" class="nav-icon"></i>
                    <span>Daftar Juara</span>
                </a>

                @if($isPanitia)

                    <a href="{{ route('panitia.dashboard') }}">
                         Dashboard
                    </a>

                    <a href="{{ route('games.index') }}">
                         Kelola Game
                    </a>

                    <a href="{{ route('kategori-kompetisi.index') }}">
                         Kategori Kompetisi
                    </a>

                    <a href="{{ route('turnamen.index') }}">
                         Kelola Turnamen
                    </a>

                    <a href="#" class="active">
                         Verifikasi Pendaftaran
                    </a>

                    <a href="{{ route('jadwal-pertandingan.index') }}">
                         Jadwal Pertandingan
                    </a>

                    <a href="{{ route('hasil-pertandingan.index') }}">
                         Hasil Pertandingan
                    </a>

                @else

                    <a href="{{ route('peserta.dashboard') }}">
                         Dashboard
                    </a>

                    <a href="{{ route('guest.turnamen') }}">
                     Lihat Turnamen
                    </a>

                    <a href="{{ route('guest.games') }}">
                     Lihat Games
                    </a>

                    <a href="{{ route('pendaftaran.create') }}">
                     Pendaftaran Saya
                    </a>

                    <a href="{{ route('peserta.jadwal-pertandingan') }}">
                     Jadwal Pertandingan
                    </a>

                    <a href="{{ route('peserta.hasil.index') }}">
                     Hasil Pertandingan
                    </a>
                    
                    @endif

                @endif

            </nav>

            <div class="sidebar-bottom">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        &#x21A9; &nbsp; Logout
                    </button>
                </form>
            </div>

        </aside>

        <div class="main-wrapper">
            <header class="topbar">

    <button type="button"
            class="sidebar-toggle"
            onclick="document.querySelector('.app-layout').classList.toggle('sidebar-collapsed')"
            aria-label="Buka atau tutup sidebar">
        &#9776;
    </button>

    <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->nama ?? 'U', 0, 1)) }}
                    </div>

                    <div>
                        <div class="user-name">
                            {{ Auth::user()->nama ?? 'Pengguna' }}
                        </div>
                        <div class="user-role">{{ $role }}</div>
                    </div>
                </div>
            </header>

            <main>
                @yield('content')
            </main>

        </div>

    </div>

@endguest

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>
