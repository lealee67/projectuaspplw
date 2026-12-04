<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->nama }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

<<<<<<< Updated upstream
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
=======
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
                        <span>▦</span> Dashboard
                    </a>

                    <a href="{{ route('games.index') }}">
                        <span>🎮</span> Kelola Game
                    </a>

                    <a href="{{ route('kategori-kompetisi.index') }}">
                        <i data-lucide="swords" class="nav-icon"></i>
                        <span>Kategori Kompetisi</span>
                    </a>

                    <a href="{{ route('verifikasi-pendaftaran.index') }}">
                        <i data-lucide="list-checks" class="nav-icon"></i>
                        <span>Verifikasi Pendaftaran</span>
                    </a>

                    <a href="{{ route('turnamen.index')}}">
                        <i data-lucide="trophy" class="nav-icon"></i>
                        <span>Turnamen</span>
                    </a>

                    <a href="{{ route('laporan.index')}}">
                        <i data-lucide="file-bar-chart" class="nav-icon"></i>
                        <span>Laporan Rekapitulasi</span>
                    </a>

                @else

                    <a href="{{ route('peserta.dashboard') }}">
                        <i data-lucide="layout-grid" style="font-size: 10px;"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('kompetisi.index') }}">
                        <i data-lucide="trophy" class="w-4 h-4"></i>
                        <span>Turnamen</span>
                    </a>

                    <a href="{{ route('pendaftaran.index') }}">
                        <i data-lucide="clipboard-list" class="nav-icon"></i>
                        <span>Pendaftaran Saya</span>
                    </a>

                    <a href="#">
                        <i data-lucide="calendar" class="nav-icon"></i>
                        <span> Jadwal Pertandingan</span>
                    </a>

                    <a href="#">
                       <i data-lucide="flag" class="nav-icon"></i>
                        <span>Hasil Pertandingan</span>
                    </a>

                @endif

            </nav>

            <div class="sidebar-bottom">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        ↪ &nbsp; Logout
                    </button>
                </form>
            </div>

        </aside>

        <div class="main-wrapper">

            <header class="topbar">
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
>>>>>>> Stashed changes
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
</html>
