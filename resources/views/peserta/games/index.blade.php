@extends('layouts.app')

@section('title', 'Daftar Game - ARCHAMP')

@push('styles')
<style>
    .peserta-header {
        margin-bottom: 24px;
    }

    .peserta-header h1 {
        font-size: 24px;
        font-weight: 800;
        color: var(--navy);
        margin-bottom: 6px;
    }

    .peserta-header p {
        font-size: 13px;
        color: var(--muted);
    }

    .peserta-game-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .peserta-game-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 24px;
        transition: 0.2s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .peserta-game-card:hover {
        border-color: var(--gold);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(23, 54, 93, 0.06);
    }

    .game-icon-box {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #FFF5DE;
        color: #C18A1D;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
    }

    .peserta-game-card h3 {
        font-size: 18px;
        font-weight: 800;
        color: var(--navy);
        margin-bottom: 6px;
    }

    .game-dev {
        font-size: 13px;
        color: var(--muted);
        margin-bottom: 18px;
    }

    .game-btn {
        display: block;
        text-align: center;
        background: var(--navy);
        color: white;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .game-btn:hover {
        background: var(--navy-dark);
        color: white;
    }

    @media (max-width: 992px) {
        .peserta-game-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .peserta-game-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="peserta-header">
    <h1>Daftar Game</h1>
    <p>Cabang game aktif yang tersedia untuk diikuti di turnamen ARCHAMP.</p>
</div>

<div class="peserta-game-grid">
    @forelse ($games as $game)
        <div class="peserta-game-card">
            <div>
                <div class="game-icon-box">
                    <i data-lucide="gamepad-2"></i>
                </div>
                <h3>{{ $game->nama_game }}</h3>
                <p class="game-dev">Developer: <strong>{{ $game->developer }}</strong></p>
            </div>

            <a href="{{ route('kompetisi.index') }}" class="game-btn">
                Lihat Turnamen
            </a>
        </div>
    @empty
        <div class="bg-white p-4 rounded border text-center text-muted" style="grid-column: 1 / -1;">
            Belum ada game aktif saat ini.
        </div>
    @endforelse
</div>
@endsection
