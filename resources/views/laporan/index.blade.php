@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Laporan Rekapitulasi</h3>

    {{-- Filter turnamen (berlaku untuk laporan 1, 3, dan 4) --}}
    <form method="GET" action="{{ route('laporan.index') }}" class="row g-2 mb-4">
        <div class="col-md-6">
            <select name="turnamen_id" class="form-select">
                <option value="">-- Semua turnamen --</option>
                @foreach ($daftarTurnamen as $t)
                    <option value="{{ $t->id }}" @selected($turnamenId === $t->id)>{{ $t->nama_turnamen }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary">Terapkan</button>
            <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    {{-- 1 --}}
    <h5>1. Jumlah Peserta per Turnamen</h5>
    <div class="table-responsive mb-4">
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Turnamen</th><th>Game</th><th>Kategori</th>
                    <th>Kuota</th><th>Total Daftar</th><th>Diterima</th><th>Ditolak</th><th>Menunggu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesertaPerTurnamen as $r)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $r->nama_turnamen }}</td>
                        <td>{{ $r->nama_game }}</td>
                        <td>{{ $r->nama_kategori }}</td>
                        <td>{{ $r->kuota_peserta }}</td>
                        <td>{{ $r->total_pendaftar }}</td>
                        <td>{{ $r->diterima }}</td>
                        <td>{{ $r->ditolak }}</td>
                        <td>{{ $r->total_pendaftar - $r->diterima - $r->ditolak }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 2 --}}
    <h5>2. Rekap Turnamen per Game</h5>
    <div class="table-responsive mb-4">
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr><th>#</th><th>Game</th><th>Jumlah Kategori</th><th>Jumlah Turnamen</th></tr>
            </thead>
            <tbody>
                @forelse ($turnamenPerGame as $r)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $r->nama_game }}</td>
                        <td>{{ $r->jumlah_kategori }}</td>
                        <td>{{ $r->jumlah_turnamen }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 3 --}}
    <h5>3. Rekap Hasil Pertandingan</h5>
    <div class="table-responsive mb-4">
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr><th>#</th><th>Turnamen</th><th>Tanggal</th><th>Peserta 1</th><th>Skor</th><th>Peserta 2</th><th>Pemenang</th></tr>
            </thead>
            <tbody>
                @forelse ($hasilPertandingan as $r)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $r->nama_turnamen }}</td>
                        <td>{{ $r->tanggal_pertandingan ? \Carbon\Carbon::parse($r->tanggal_pertandingan)->format('d/m/Y') : '-' }}</td>
                        <td>{{ $r->peserta_1 ?? '-' }}</td>
                        <td class="text-center">{{ $r->skor_peserta_1 }} - {{ $r->skor_peserta_2 }}</td>
                        <td>{{ $r->peserta_2 ?? '-' }}</td>
                        <td><strong>{{ $r->pemenang }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada hasil pertandingan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 4 --}}
    <h5>4. Juara Turnamen</h5>
    <div class="table-responsive mb-4">
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr><th>#</th><th>Turnamen</th><th>Peringkat</th><th>Peserta</th></tr>
            </thead>
            <tbody>
                @forelse ($juara as $r)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $r->nama_turnamen }}</td>
                        <td>Juara {{ $r->peringkat }}</td>
                        <td>{{ $r->nama_peserta }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada juara yang ditetapkan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
