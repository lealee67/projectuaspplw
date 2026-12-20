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
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 28px;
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

    .summary-box {
    cursor: pointer;
    transition: 0.2s;
    }

    .summary-box:hover {
        border-color: var(--gold);
        transform: translateY(-2px);
        box-shadow: 0 5px 14px rgba(23, 54, 93, 0.08);
    }

    .summary-box.active {
        border: 2px solid var(--gold);
        background: #FFFBF0;
    }

    .summary-box.active strong {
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

    .status-pembayaran {
    background: #FFF5DE;
    color: #A8750D;
    }

    .status-pembayaran::before {
        background: #F4B942;
    }

    .status-lunas {
        background: #E6F7ED;
        color: #157347;
    }

    .status-lunas::before {
        background: #198754;
    }

    .btn-bayar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: var(--navy);
        color: white;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        transition: 0.2s;
    }

    .btn-bayar:hover {
        background: var(--navy-dark);
        color: var(--gold);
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
    margin-top: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    }

    .pagination-info {
        font-size: 12px;
        color: var(--muted);
    }

    .custom-pagination {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .page-btn {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: var(--white);
        color: var(--navy);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.2s;
    }

    .page-btn svg {
        width: 16px;
        height: 16px;
    }

    .page-btn:hover:not(.disabled) {
        border-color: var(--gold);
        color: var(--navy);
        background: #FFFBF0;
    }

    .page-btn.active {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
    }

    .page-btn.disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    @media (max-width: 768px) {
        .summary-strip {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    .btn-lihat-alasan {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #FDECEC;
    color: #B02A37;
    border: none;
    border-radius: 8px;
    padding: 9px 14px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
    min-width: max-content;
    justify-content: center;
    }

    .action-cell {
    text-align: center;
    }

    .action-cell .btn-lihat-alasan {
        margin-inline: auto;
    }

    .btn-lihat-alasan:hover {
        background: #B02A37;
        color: #fff;
    }

    .btn-lihat-alasan:focus-visible {
        outline: 2px solid #B02A37;
        outline-offset: 3px;
    }

    .modal-alasan {
    position: fixed;
    inset: 0;
    margin: auto;
    border: none;
    border-radius: 18px;
    padding: 24px;
    width: 90%;
    max-width: 420px;
    height: fit-content;
    max-height: 80vh;
    box-sizing: border-box;
    box-shadow: 0 15px 45px rgba(0, 0, 0, 0.18);
    }

    .modal-alasan h5 {
        margin: 0;
        line-height: 1.4;
    }

    .modal-alasan p {
        margin: 12px 0 20px;
        line-height: 1.6;
    }

    .modal-alasan .btn-bayar {
        min-width: 76px;
    }

    .modal-alasan::backdrop {
        background: rgba(15, 30, 50, 0.55);
        backdrop-filter: blur(3px);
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

    <div class="summary-strip">
    <div class="summary-box {{ $filter === 'all' ? 'active' : '' }}" data-filter="all">
        <span>Total Pendaftaran</span>
        <strong>{{ $totalCount }}</strong>
    </div>

    <div class="summary-box {{ $filter === 'menunggu' ? 'active' : '' }}" data-filter="menunggu">
        <span>Menunggu Verifikasi</span>
        <strong>{{ $pendingCount }}</strong>
    </div>

    <div class="summary-box {{ $filter === 'perlu-dibayar' ? 'active' : '' }}" data-filter="perlu-dibayar">
        <span>Perlu Dibayar</span>
        <strong>{{ $perluBayarCount }}</strong>
    </div>

    <div class="summary-box" data-filter="selesai">
        <span>Terdaftar</span>
        <strong>{{ $selesaiCount }}</strong>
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
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftaran as $p)
                        @php
                            $statusKey = strtolower((string) $p->status);

                            $members = $p->detailPendaftaran->pluck('nama_anggota')->filter();

                            $perluBayar = $statusKey === 'menunggu pembayaran';

                            $sudahBayar = $p->pembayaran !== null
                                && $p->pembayaran->status === 'lunas';

                            $statusLabel = match ($statusKey) {
                                'menunggu' => 'Menunggu Verifikasi',
                                'menunggu pembayaran' => 'Menunggu Pembayaran',
                                'terdaftar' => 'Terdaftar',
                                'ditolak' => 'Ditolak',
                                default => ucfirst($p->status),
                            };

                            $statusClass = match ($statusKey) {
                                'terdaftar' => 'status-diterima',
                                'menunggu pembayaran' => 'status-pembayaran',
                                'ditolak' => 'status-ditolak',
                                default => 'status-menunggu',
                            };

                            $rowNumber = method_exists($pendaftaran, 'firstItem')
                                ? $pendaftaran->firstItem() + $loop->index
                                : $loop->iteration;
                        @endphp

                        <tr data-filter="{{ match ($statusKey) {
                            'menunggu' => 'menunggu',
                            'menunggu pembayaran' => 'perlu-dibayar',
                            'terdaftar' => 'selesai',
                            'ditolak' => 'ditolak',
                            default => 'menunggu',
                        } }}">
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
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td>
                                <span class="date-text">{{ $p->created_at->format('d M Y') }}</span>
                                <span class="time-text">{{ $p->created_at->format('H:i') }} WIB</span>
                            </td>
                            <td>
                               @if ($perluBayar && !$sudahBayar)
                                    <a href="{{ route('pembayaran.create', $p->id) }}" class="btn-bayar">
                                        <i data-lucide="wallet" style="width: 14px; height: 14px;"></i>
                                        Bayar Sekarang
                                    </a>
                                @elseif ($statusKey === 'terdaftar')
                                    <span class="text-success fw-semibold" style="font-size: 11px;">
                                        <i data-lucide="check-circle" style="width: 14px; height: 14px; vertical-align: middle;"></i>
                                        Terdaftar
                                    </span>
                                @elseif ($statusKey === 'ditolak')
                                    <button
                                        type="button"
                                        class="btn-lihat-alasan"
                                        onclick="document.getElementById('alasan-{{ $p->id }}').showModal()">
                                        <i data-lucide="eye" style="width: 14px; height: 14px;"></i>
                                        Lihat Alasan
                                    </button>

                                    <dialog id="alasan-{{ $p->id }}" class="modal-alasan">

                                        <h5 style="color: var(--navy); font-weight: 800;">
                                            Alasan Penolakan
                                        </h5>

                                        <p style="font-size: 13px; color: var(--muted); margin-top: 12px;">
                                            {{ $p->alasan_penolakan ?: 'Tidak ada alasan penolakan yang tercatat.' }}
                                        </p>

                                        <button
                                            type="button"
                                            class="btn-bayar"
                                            onclick="this.closest('dialog').close()">
                                            Tutup
                                        </button>
                                    </dialog>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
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

    @if ($pendaftaran->hasPages())
        <div class="pagination-wrapper">
            <span class="pagination-info">
                Menampilkan {{ $pendaftaran->firstItem() }}–{{ $pendaftaran->lastItem() }}
                dari {{ $pendaftaran->total() }} pendaftaran
            </span>

            <div class="custom-pagination">
                @if ($pendaftaran->onFirstPage())
                    <span class="page-btn disabled">
                        <i data-lucide="chevron-left"></i>
                    </span>
                @else
                    <a href="{{ $pendaftaran->previousPageUrl() }}" class="page-btn">
                        <i data-lucide="chevron-left"></i>
                    </a>
                @endif

                @for ($page = 1; $page <= $pendaftaran->lastPage(); $page++)
                    <a href="{{ $pendaftaran->url($page) }}"
                    class="page-btn {{ $pendaftaran->currentPage() == $page ? 'active' : '' }}">
                        {{ $page }}
                    </a>
                @endfor

                @if ($pendaftaran->hasMorePages())
                    <a href="{{ $pendaftaran->nextPageUrl() }}" class="page-btn">
                        <i data-lucide="chevron-right"></i>
                    </a>
                @else
                    <span class="page-btn disabled">
                        <i data-lucide="chevron-right"></i>
                    </span>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cards = document.querySelectorAll('.summary-box');

    cards.forEach(card => {
        card.addEventListener('click', function () {
            const filter = this.dataset.filter;
            window.location.href = `?filter=${filter}`;
        });
    });
});
</script>
@endpush
