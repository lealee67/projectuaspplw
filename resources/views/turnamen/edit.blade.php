@extends('layouts.app')

@section('content')
<style>
    .archamp-title {
        color: #0B2545;
        font-weight: 700;
        letter-spacing: -0.02em;
    }
    .archamp-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        overflow: hidden;
    }
    .archamp-card-header {
        background-color: #F8FAFC;
        border-bottom: 1px solid #E2E8F0;
        padding: 1rem 1.5rem;
        font-weight: 600;
        color: #0B2545;
        font-size: 0.95rem;
    }
    .archamp-card-body {
        padding: 1.5rem;
    }
    .btn-navy-archamp {
        background-color: #0B2545;
        border: 1px solid #0B2545;
        color: #FFFFFF;
        font-weight: 600;
        font-size: 0.875rem;
        border-radius: 10px;
        padding: 0.55rem 1.25rem;
        transition: all 0.15s ease;
    }
    .btn-navy-archamp:hover {
        background-color: #133866;
        border-color: #133866;
        color: #FFFFFF;
    }
    .btn-outline-archamp {
        border: 1px solid #CBD5E1;
        background-color: #FFFFFF;
        color: #0F172A;
        font-weight: 600;
        font-size: 0.875rem;
        border-radius: 10px;
        padding: 0.55rem 1.15rem;
        transition: all 0.15s ease;
    }
    .btn-outline-archamp:hover {
        background-color: #F8FAFC;
        border-color: #94A3B8;
        color: #0F172A;
    }
</style>

<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="archamp-title mb-1">Edit Turnamen</h2>
            <p class="text-muted mb-0" style="font-size: 0.925rem;">
                Perbarui informasi turnamen, jadwal pelaksanaan, kuota peserta, dan status pendaftaran.
            </p>
        </div>

        <a href="{{ route('turnamen.index') }}" class="btn btn-outline-archamp">
            Kembali
        </a>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Card --}}
    <div class="archamp-card shadow-sm">
        <div class="archamp-card-header">
            Form Data Turnamen
        </div>

        <div class="archamp-card-body">
            <form action="{{ route('turnamen.update', $turnamen) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('turnamen.form')

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('turnamen.index') }}" class="btn btn-outline-archamp">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-navy-archamp">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
