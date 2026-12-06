@extends('layouts.app')

@section('title', 'Pendaftaran Saya - ARCHAMP')

@push('styles')
<style>
    .reg-wrapper {
        max-width: 1200px;
    }

    .reg-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .reg-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        color: #C18A1D;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .reg-title {
        font-size: 24px;
        font-weight: 800;
        color: var(--navy);
        margin: 0;
    }

    .reg-subtitle {
        font-size: 13px;
        color: var(--muted);
        margin-top: 4px;
        margin-bottom: 0;
    }

    .btn-archamp-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--gold);
        color: var(--navy);
        font-size: 13px;
        font-weight: 800;
        padding: 11px 18px;
        border-radius: 10px;
        border: none;
        transition: 0.2s;
    }

    .btn-archamp-primary:hover {
        background: #FFD16F;
        color: var(--navy);
        transform: translateY(-2px);
    }

    /* RINGKASAN STATUS */
    .summary-strip {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }

    .summary-box {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .summary-box span {
        font-size: 12px;
        font-weight: 600;
        color: var(--muted);
    }

    .summary-box strong {
        font-size: 20px;
        font-weight: 800;
        color: var(--navy);
    }

    /* KARTU TABEL */
    .reg-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(23, 54, 93, 0.04);
    }

    .reg-table {
        margin-bottom: 0;
    }

    .reg-table thead th {
        background: #F8FAFC;
        color: var(--navy);
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 14px 16px;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    .reg-table tbody td {
        padding: 16px;
        border-color: #EEF2F6;
        font-size: 13px;
        color: var(--text);
        vertical-align: middle;
    }

    .reg-table tbody tr:hover {
        background: #FCFDFE;
    }

    .tournament-name {
        font-weight: 800;
        color: var(--navy);
        font-size: 14px;
        margin-bottom: 2px;
    }

    .game-pill {
        display: inline-block;
        background: #EEF3F9;
        color: var(--navy);
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
        margin-bottom: 4px;
    }

    .category-text {
        display: block;
        font-size: 12px;
        color: var(--muted);
        font-weight: 600;
    }

    .team-name {
        font-weight: 700;
        color: var(--navy);
    }

    .member-count {
        font-size: 12px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 6px;
        display: block;
    }

    .member-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        max-width: 280px;
    }

    .member-chip {
        background: #F4F6F9;
        border: 1px solid #E4E9F0;
        color: #3B4A60;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 20px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 700;
        padding: 5px 11px;
        border-radius: 20px;
        white-space: nowrap;
    }

    .status-badge::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .status-diterima {
        background: #E6F7ED;
        color: #157347;
    }

    .status-diterima::before {
        background: #198754;
    }

    .status-ditolak {
        background: #FDECEC;
        color: #B02A37;
    }

    .status-ditolak::before {
        background: #DC3545;
    }

    .status-menunggu {
        background: #FFF5DE;
        color: #B47B0E;
    }

    .status-menunggu::before {
        background: #F4B942;
    }

    .date-text {
        font-size: 12px;
        font-weight: 600;
        color: var(--navy);
        white-space: nowrap;
    }

    .time-text {
        display: block;
        font-size: 11px;
        color: var(--muted);
    }

    .empty-box {
        padding: 48px 20px;
        text-align: center;
    }

    .empty-box p {
        color: var(--muted);
        font-size: 14px;
        margin-bottom: 14px;
    }

    .pagination-wrapper {
        margin-top: 18px;
        display: flex;
        justify-content: flex-end;
    }

    @media (max-width: 768px) {
        .summary-strip {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="reg-wrapper">
    <div class="reg-header">
        <div>
            <div class="reg-label">Peserta Turnamen</div>
            <h1 class="reg-title">Pendaftaran Saya</h1>
            <p class="reg-subtitle">Pantau status verifikasi tim, daftar anggota, dan riwayat pendaftaran turnamenmu.</p>
        </div>

        <a href="{{ route('pendaftaran.create') }}" class="btn-archamp-primary">
            <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
            <span>Daftar Turnamen</span>
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            {{ session('success') }}
        </div>
    @endif

    @php
        $statusCollection = method_exists($pendaftaran, 'getCollection') ? $pendaftaran->getCollection() : collect($pendaftaran);
        $totalCount    = method_exists($pendaftaran, 'total') ? $pendaftaran->total() : $statusCollection->count();
        $acceptedCount = $statusCollection->where('status', 'diterima')->count();
        $pendingCount  = $statusCollection->whereNotIn('status', ['diterima', 'ditolak'])->count();
    @endphp

    <div class="summary-strip">
        <div class="summary-box">
            <span>Total Pendaftaran</span>
            <strong>{{ $totalCount }}</strong>
        </div>
        <div class="summary-box">
            <span>Menunggu Verifikasi</span>
            <strong style="color: #C18A1D;">{{ $pendingCount }}</strong>
        </div>
        <div class="summary-box">
            <span>Diterima</span>
            <strong style="color: #157347;">{{ $acceptedCount }}</strong>
        </div>
    </div>

    <div class="reg-card">
        <div class="table-responsive">
            <table class="table reg-table align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 52px;">#</th>
                        <th>Turnamen</th>
                        <th>Game & Kategori</th>
                        <th>Tim / Peserta</th>
                        <th>Anggota</th>
                        <th>Status</th>
                        <th>Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftaran as $p)
                        @php
                            $statusKey = strtolower((string) $p->status);
                            $statusClass = match ($statusKey) {
                                'diterima' => 'status-diterima',
                                'ditolak'  => 'status-ditolak',
                                default    => 'status-menunggu',
                            };
                            $members = $p->detailPendaftaran->pluck('nama_anggota')->filter();
                            $rowNumber = method_exists($pendaftaran, 'firstItem')
                                ? $pendaftaran->firstItem() + $loop->index
                                : $loop->iteration;
                        @endphp
                        <tr>
                            <td class="text-center fw-bold text-muted">{{ $rowNumber }}</td>
                            <td>
                                <div class="tournament-name">{{ $p->turnamen->nama_turnamen ?? '-' }}</div>
                            </td>
                            <td>
                                <span class="game-pill">{{ $p->turnamen->kategoriKompetisi->game->nama_game ?? '-' }}</span>
                                <span class="category-text">{{ $p->turnamen->kategoriKompetisi->nama_kategori ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="team-name">{{ $p->nama_tim ?? $members->first() ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="member-count">{{ $members->count() }} orang</span>
                                @if ($members->isNotEmpty())
                                    <div class="member-chips">
                                        @foreach ($members as $member)
                                            <span class="member-chip">{{ $member }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td>
                                <span class="date-text">{{ $p->created_at->format('d M Y') }}</span>
                                <span class="time-text">{{ $p->created_at->format('H:i') }} WIB</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-box">
                                    <p>Kamu belum mendaftar di turnamen mana pun.</p>
                                    <a href="{{ route('pendaftaran.create') }}" class="btn-archamp-primary">
                                        + Daftar Turnamen Sekarang
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (method_exists($pendaftaran, 'links'))
        <div class="pagination-wrapper">
            {{ $pendaftaran->links() }}
        </div>
    @endif
</div>
@endsection
