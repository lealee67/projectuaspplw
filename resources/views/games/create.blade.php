@extends('layouts.app')

@section('title', 'Tambah Game - ARCHAMP')

@section('content')
<div class="gm-narrow">

    <a href="{{ route('games.index') }}" class="gm-back">&larr; Kembali</a>

    <div class="gm-head">
        <h1>Tambah Game</h1>
        <p class="gm-sub">Tambahkan game baru yang akan dipertandingkan.</p>
    </div>

    <div class="gm-card">
        <div class="gm-card-body">
            <form action="{{ route('games.store') }}" method="POST">
                @csrf
                @include('games.form')
            </form>
        </div>
    </div>
</div>
@endsection
