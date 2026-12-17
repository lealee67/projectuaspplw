
@extends('layouts.app')

@section('title', 'Tambah Kategori Kompetisi - Archamp')

@section('content')
<div class="kk-narrow">

    <a href="{{ route('kategori-kompetisi.index') }}" class="kk-back">&larr; Kembali</a>

    <div class="kk-head">
        <h1>Tambah Kategori Kompetisi</h1>
        <p class="kk-sub">Tambahkan kategori kompetisi baru.</p>
    </div>

    <div class="kk-card">
        <div class="kk-card-body">
            <form action="{{ route('kategori-kompetisi.store') }}" method="POST">
                @csrf
                @include('panitia.kategori-kompetisi.form')
            </form>
        </div>
    </div>
</div>
@endsection
