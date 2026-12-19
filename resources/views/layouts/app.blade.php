
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'ARCHAMP')</title>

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
            <a href="{{ route('login') }}" class="login-btn">Login</a>
            <a href="{{ route('register') }}" class="register-btn">Daftar</a>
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

</body>
</html>
