
@extends('layouts.app')

@section('title', 'Daftar Games - ARCHAMP')

@push('styles')
<style>
    .games-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 25px 10px 60px;
    }

    .games-header {
        margin-bottom: 35px;
    }

    .games-label {
        display: inline-block;
        color: #C18A1D;
        background: #FFF5DE;
        padding: 8px 15px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 15px;
    }

    .games-header h1 {
        color: #17365D;
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .games-header p {
        color: #7B8798;
        font-size: 14px;
        line-height: 1.8;
    }

    .games-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .game-card {
        background: #FFFFFF;
        border: 1px solid #E8ECF2;
        border-radius: 15px;
        padding: 28px;
        transition: 0.25s;
    }

    .game-card:hover {
        transform:none;
        border-color: #e8ecf2;
        box-shadow: none;
    }

    .game-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .game-icon {
        width: 72px;
        height: 72px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EDF2F8;
        border-radius: 12px;
        overflow: hidden;
    }

    .game-icon img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .game-status {
        background: #E8F6ED;
        color: #27834B;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .game-card h3 {
        color: #17365D;
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .game-developer {
        color: #7B8798;
        font-size: 13px;
        line-height: 1.7;
    }

    .game-developer strong {
        color: #253247;
    }

    .game-card-line {
        height: 3px;
        width: 45px;
        background: #F4B942;
        border-radius: 5px;
        margin-top: 22px;
    }

    .games-empty {
        grid-column: 1 / -1;
        background: white;
        border: 1px solid #E8ECF2;
        border-radius: 15px;
        padding: 45px 20px;
        text-align: center;
        color: #7B8798;
    }

    @media (max-width: 900px) {
        .games-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .games-container {
            padding: 10px 0 40px;
        }

        .games-header h1 {
            font-size: 26px;
        }

        .games-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="games-container">

    <div class="games-header">

        <h1>Daftar Games</h1>

        <p>
            Jelajahi berbagai game yang hadir di ARCHAMP dan temukan
            pilihan kompetisi e-sports yang menarik untuk diikuti.
        </p>
    </div>

    <div class="games-grid">

        @forelse ($games as $game)

            <div class="game-card">

                <div class="game-card-top">
                    <div class="game-icon">
    @if ($game->nama_game == 'Mobile Legends')
        <img src="{{ asset('images/games/mobile-legends.jpg') }}"
             alt="Mobile Legends">
    @elseif ($game->nama_game == 'Roblox')
        <img src="{{ asset('images/games/roblox.jpg') }}"
             alt="Roblox">
    @elseif ($game->nama_game == 'Valorant')
        <img src="{{ asset('images/games/valorant.jpg') }}"
             alt="Valorant">
    @endif
</div>
                </div>

                <h3>{{ $game->nama_game }}</h3>

                <p class="game-developer">
                    Developer:
                    <strong>{{ $game->developer ?? '-' }}</strong>
                </p>

                <div class="game-card-line"></div>

            </div>

        @empty

            <div class="games-empty">
                <h3>Belum Ada Game</h3>
                <p>Belum ada game yang tersedia saat ini.</p>
            </div>

        @endforelse

    </div>

</div>
<div class="games-footer">
    And many more games to come!
</div>
@endsection
