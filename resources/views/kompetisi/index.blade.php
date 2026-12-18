@extends('layouts.app')

@section('title', 'Turnamen - ARCHAMP')

@push('styles')
    @include('kompetisi.styles')
@endpush

@section('content')
@php
    $label = [
        'berlangsung' => 'Sedang berlangsung',
        'dibuka'      => 'Pendaftaran dibuka',
        'selesai'     => 'Selesai',
    ];
    $badge = [
        'berlangsung' => ['live', 'Berlangsung'],
        'dibuka'      => ['open', 'Pendaftaran dibuka'],
        'selesai'     => ['done', 'Selesai'],
    ];
@endphp

<div class="kp">

    <div class="kp-head">
        <div>
            <h1>Turnamen</h1>
            <p>Lihat turnamen yang sedang berjalan, atau pilih yang masih menerima pendaftaran.</p>
        </div>

        <nav class="kp-tabs" aria-label="Filter status turnamen">
            @foreach ($tab as $s)
                <a href="{{ route('kompetisi.index', ['status' => $s]) }}"
                   class="kp-tab {{ $status === $s ? 'active' : '' }}"
                   @if ($status === $s) aria-current="page" @endif>
                    {{ $label[$s] }}
                    <span class="kp-tab-count">{{ $jumlah[$s] ?? 0 }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="kp-grid">
        @forelse ($turnamen as $t)
            @php
                $kat    = $t->kategoriKompetisi;
                $kuota  = max($t->kuota_peserta, 1);
                $persen = min(100, round($t->peserta_diterima_count / $kuota * 100));
                $penuh  = $t->peserta_diterima_count >= $t->kuota_peserta;
                $format = ($kat && $kat->maksimal_anggota > 1)
                    ? 'Tim, ' . $kat->minimal_anggota . '–' . $kat->maksimal_anggota . ' anggota'
                    : 'Individu';
                [$kelasStatus, $teksStatus] = $badge[$t->status] ?? ['done', ucfirst($t->status)];
                $mulai   = $t->tanggal_mulai->locale('id');
                $selesai = $t->tanggal_selesai->locale('id');
            @endphp

            <article class="kp-card">
                <div class="kp-card-top">
                    <div class="kp-game">
                        <span>{{ $kat->game->nama_game ?? '-' }}</span>
                        <span class="kp-status {{ $kelasStatus }}"><span class="kp-dot"></span>{{ $teksStatus }}</span>
                    </div>
                    <h3>{{ $t->nama_turnamen }}</h3>
                </div>

                <div class="kp-card-body">
                    <div class="kp-chips">
                        <span class="kp-chip">{{ $kat->nama_kategori ?? '-' }}</span>
                        <span class="kp-chip gold">{{ $format }}</span>
                    </div>

                    <div class="kp-date">
                        <div class="kp-date-tile">
                            <strong>{{ $mulai->isoFormat('D') }}</strong>
                            <span>{{ $mulai->isoFormat('MMM') }}</span>
                        </div>
                        <div class="kp-date-text">
                            <strong>{{ $mulai->isoFormat('D MMM') }} – {{ $selesai->isoFormat('D MMM YYYY') }}</strong>
                            <small>Tanggal pelaksanaan</small>
                        </div>
                    </div>

                    <div>
                        <div class="kp-quota-row">
                            <span>Peserta diterima</span>
                            <span><strong>{{ $t->peserta_diterima_count }}</strong> dari {{ $t->kuota_peserta }}</span>
                        </div>
                        <div class="kp-bar {{ $penuh ? 'full' : '' }}"
                             role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $persen }}">
                            <span style="width: {{ $persen }}%"></span>
                        </div>
                    </div>

                    <div class="kp-foot">
                        <div class="kp-price">
                            <small>Biaya pendaftaran</small>
                            <strong>{{ $t->biaya_pendaftaran > 0 ? 'Rp ' . number_format($t->biaya_pendaftaran, 0, ',', '.') : 'Gratis' }}</strong>
                        </div>
                        <a href="{{ route('kompetisi.show', $t) }}"
                           class="kp-btn {{ $t->status === 'dibuka' && ! $penuh ? 'gold' : '' }}">
                            Lihat detail
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="kp-empty">
                @if ($status === 'berlangsung')
                    <h3>Belum ada turnamen yang sedang berlangsung</h3>
                    <p>Turnamen akan muncul di sini begitu pertandingannya dimulai.<br>Sementara itu, kamu bisa mendaftar di turnamen yang masih dibuka.</p>
                    <a href="{{ route('kompetisi.index', ['status' => 'dibuka']) }}" class="kp-btn gold">Lihat turnamen yang dibuka</a>
                @elseif ($status === 'dibuka')
                    <h3>Belum ada turnamen yang membuka pendaftaran</h3>
                    <p>Cek lagi nanti, panitia akan menambahkan turnamen baru.</p>
                @else
                    <h3>Belum ada turnamen yang selesai</h3>
                    <p>Hasil dan juara akan tampil di sini setelah turnamen berakhir.</p>
                @endif
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $turnamen->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
