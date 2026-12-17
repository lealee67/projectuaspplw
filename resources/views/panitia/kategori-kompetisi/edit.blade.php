@extends('layouts.app')

@section('title', 'Edit Kategori Kompetisi - Archamp')

@section('content')
<div class="kk-narrow">

    <a href="{{ route('kategori-kompetisi.index') }}" class="kk-back">&larr; Kembali</a>

    <div class="kk-head">
        <h1>Edit Kategori Kompetisi</h1>
        <p class="kk-sub">Ubah data untuk {{ $kategori->nama_kategori }}.</p>
    </div>

    <div class="kk-card">
        <div class="kk-card-body">
            <form action="{{ route('kategori-kompetisi.update', $kategori->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('panitia.kategori-kompetisi.form')
            </form>
        </div>
    </div>
</div>
@endsection
