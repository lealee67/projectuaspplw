
@extends('layouts.app')

@section('title', 'Daftar Turnamen - ARCHAMP')

@push('styles')
<style>
    .turnamen-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 25px 10px 60px;
    }

    .turnamen-header {
        margin-bottom: 35px;
    }

    .turnamen-header h1 {
        color: #17365D;
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .turnamen-header p {
        color: #7B8798;
        font-size: 14px;
        line-height: 1.8;
    }

    .turnamen-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .turnamen-card {
        background: #FFFFFF;
        border: 1px solid #E8ECF2;
        border-radius: 20px;
        padding: 32px;
        transition: none;
    }

    .turnamen-card:hover {
        transform: none;
        border-color: #E8ECF2;
        box-shadow: none;
    }

    .turnamen-card h3 {
        color: #17365D;
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 22px;
        line-height: 1.5;
    }

    .turnamen-info {
        margin-bottom: 10px;
        color: #7B8798;
        font-size: 14px;
    }

    .turnamen-info strong {
        color: #253247;
        font-weight: 700;
    }

    .turnamen-card-line {
        height: 3px;
        width: 45px;
        background: #F4B942;
        border-radius: 5px;
        margin-top: 24px;
    }

    .turnamen-empty {
        grid-column: 1 / -1;
        background: #FFFFFF;
        border: 1px solid #E8ECF2;
        border-radius: 20px;
        padding: 45px 20px;
        text-align: center;
        color: #7B8798;
    }

    @media (max-width: 900px) {
        .turnamen-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .turnamen-container {
            padding: 10px 0 40px;
        }

        .turnamen-header h1 {
            font-size: 26px;
        }

        .turnamen-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="turnamen-container">

    <div class="turnamen-header">
        <h1>Daftar Turnamen</h1>

        <p>
            Temukan berbagai turnamen ARCHAMP dan lihat pilihan
            game serta kategori kompetisi yang tersedia.
        </p>
    </div>

    <div class="turnamen-grid">

        @forelse ($turnamen as $item)

            <div class="turnamen-card">

                <h3>{{ $item->nama_turnamen }}</h3>

                <p class="turnamen-info">
                    <strong>Game:</strong>
                    {{ $item->kategoriKompetisi->game->nama_game ?? '-' }}
                </p>

                <p class="turnamen-info">
                    <strong>Kategori:</strong>
                    {{ $item->kategoriKompetisi->nama_kategori ?? '-' }}
                </p>

                <div class="turnamen-card-line"></div>

            </div>

        @empty

            <div class="turnamen-empty">
                <h3>Belum Ada Turnamen</h3>
                <p>Belum ada turnamen yang tersedia saat ini.</p>
            </div>

        @endforelse

    </div>

</div>

@endsection
