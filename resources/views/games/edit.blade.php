@extends('layouts.app')

@section('title', 'Edit Game - ARCHAMP')

@section('content')
<div class="gm-narrow">

    <a href="{{ route('games.index') }}" class="gm-back">&larr; Kembali</a>

    <div class="gm-head">
        <h1>Edit Game</h1>
        <p class="gm-sub">Ubah data untuk {{ $game->nama_game }}.</p>
    </div>

    <div class="gm-card">
        <div class="gm-card-body">
            <form action="{{ route('games.update', $game->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('games.form')
            </form>
        </div>
    </div>
</div>
@endsection
