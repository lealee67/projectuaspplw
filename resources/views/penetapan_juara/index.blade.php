@extends('layouts.app')

@section('content')
<style>
    .juara-page {
        background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.08), transparent 45%),
                    radial-gradient(circle at top left, rgba(16, 185, 129, 0.07), transparent 40%);
        min-height: 75vh;
    }
    .juara-card {
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 10px 30px -12px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }
    .juara-table thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748b;
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 14px 18px;
        font-weight: 700;
    }
    .juara-table tbody td {
        padding: 16px 18px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .juara-table tbody tr {
        transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .juara-table tbody tr:hover {
        background-color: #f8faff;
    }
    .juara-table tbody tr:last-child td {
        border-bottom: none;
    }
    .tournament-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.9rem;
        background: linear-gradient(135deg, #4f46e5, #06b6d4);
        color: #fff;
        flex-shrink: 0;
    }
    .badge-done {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 0.78rem;
    }
    .badge-pending {
        background-color: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 0.78rem;
    }
    .btn-lihat-hasil {
        border-radius: 10px;
        padding: 7px 14px;
        font-weight: 600;
        font-size: 0.84rem;
        background: #0f172a;
        border-color: #0f172a;
        color: #fff;
        transition: all 0.15s ease;
    }
    .btn-lihat-hasil:hover {
        background: #4f46e5;
        border-color: #4f46e5;
        color: #fff;
    }
    .btn-lihat-hasil.is-ready {
        background: #4f46e5;
        border-color: #4f46e5;
    }
    .btn-lihat-hasil.is-ready:hover {
        background: #4338ca;
        border-color: #4338ca;
    }
    .match-progress {
        height: 6px;
        border-radius: 999px;
        background-color: #e2e8f0;
        overflow: hidden;
        width: 110px;
        margin: 6px auto 0;
    }
    .match-progress-bar {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #4f46e5, #10b981);
    }
</style>

<div class="juara-page py-4 py-md-5">
    <div class="container">

        {{-- Header --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-primary bg-opacity-10 text-primary fw-semibold small mb-2">
                    <span>🏆</span>
                    <span>E-Tourney &bull; Hall of Champions</span>
                </div>
                <h2 class="fw-bold text-dark mb-1">Hasil & Daftar Juara Turnamen</h2>
                <p class="text-muted mb-0">
                    Pantau progres pertandingan dan cek pengumuman juara resmi setiap turnamen.
                </p>
            </div>

            <a href="{{ route('peserta.dashboard') }}" class="btn btn-white border bg-white text-dark fw-semibold px-3 py-2 rounded-3 shadow-sm align-self-start align-self-md-auto">
                &larr; Kembali ke Dashboard
            </a>
        </div>

        {{-- Ringkasan Cepat --}}
        @php
            $collection = method_exists($turnamen, 'getCollection') ? $turnamen->getCollection() : collect($turnamen);
            $totalTurnamen = method_exists($turnamen, 'total') ? $turnamen->total() : $collection->count();
            $sudahDitetapkan = $collection->where('penetapan_juara_count', '>', 0)->count();
        @endphp
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-md-4">
                <div class="p-3 rounded-4 bg-white border shadow-sm d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium">Total Turnamen</div>
                        <div class="fs-4 fw-bold text-dark">{{ $totalTurnamen }}</div>
                    </div>
                    <span class="fs-4">🎮</span>
                </div>
            </div>
            <div class="col-sm-6 col-md-4">
                <div class="p-3 rounded-4 bg-white border shadow-sm d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium">Juara Sudah Ditetapkan</div>
                        <div class="fs-4 fw-bold text-success">{{ $sudahDitetapkan }}</div>
                    </div>
                    <span class="fs-4">🥇</span>
                </div>
            </div>
        </div>

        {{-- Tabel Turnamen --}}
        <div class="juara-card">
            <div class="table-responsive">
                <table class="table juara-table mb-0">
                    <thead>
                        <tr>
                            <th>Turnamen</th>
                            <th>Kategori & Game</th>
                            <th class="text-center">Pertandingan</th>
                            <th class="text-center">Status Juara</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($turnamen as $item)
                            @php
                                $namaTurnamen = $item->nama_turnamen ?? $item->nama ?? 'Turnamen #' . $item->id;
                                $inisial = strtoupper(mb_substr(trim($namaTurnamen), 0, 2));
                                $selesai = (int) ($item->jadwal_selesai_count ?? 0);
                                $totalMatch = (int) ($item->jadwal_pertandingan_count ?? 0);
                                $persen = $totalMatch > 0 ? min(100, round(($selesai / $totalMatch) * 100)) : 0;
                                $isDone = ($item->penetapan_juara_count ?? 0) > 0;
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="tournament-icon">{{ $inisial }}</div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $namaTurnamen }}</div>
                                            <div class="text-muted small">ID Turnamen #{{ $item->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">
                                        {{ $item->kategoriKompetisi->nama_kategori ?? '-' }}
                                    </div>
                                    <div class="text-muted small">
                                        {{ $item->kategoriKompetisi->game->nama_game ?? 'Game tidak tercatat' }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="fw-semibold text-dark">{{ $selesai }} / {{ $totalMatch }}</span>
                                    <span class="text-muted small">selesai</span>
                                    <div class="match-progress">
                                        <div class="match-progress-bar" style="width: {{ $persen }}%;"></div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if ($isDone)
                                        <span class="badge-done">● Sudah Ditetapkan</span>
                                    @else
                                        <span class="badge-pending">○ Belum Ditetapkan</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('peserta.penetapan-juara.show', $item) }}"
                                       class="btn btn-lihat-hasil {{ $isDone ? 'is-ready' : '' }}">
                                        Lihat Hasil &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="fw-semibold text-dark mb-1">Belum ada data turnamen</div>
                                    <div class="text-muted small">Turnamen yang tersedia akan muncul di halaman ini.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if (method_exists($turnamen, 'links'))
            <div class="mt-4">
                {{ $turnamen->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
