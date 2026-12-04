@extends('layouts.app')

@section('title', $turnamen->nama_turnamen . ' - ARCHAMP')

@push('styles')
    @include('kompetisi.styles')
@endpush

@section('content')
@php
    $kat    = $turnamen->kategoriKompetisi;
    $kuota  = max($turnamen->kuota_peserta, 1);
    $persen = min(100, round($jumlahPeserta / $kuota * 100));
    $penuh  = $jumlahPeserta >= $turnamen->kuota_peserta;
    $format = ($kat && $kat->maksimal_anggota > 1)
        ? 'Tim, ' . $kat->minimal_anggota . '–' . $kat->maksimal_anggota . ' anggota'
        : 'Individu';
    $badge = [
        'berlangsung' => ['live', 'Berlangsung'],
        'dibuka'      => ['open', 'Pendaftaran dibuka'],
        'selesai'     => ['done', 'Selesai'],
    ];
    [$kelasStatus, $teksStatus] = $badge[$turnamen->status] ?? ['done', ucfirst($turnamen->status)];
    $mulai   = $turnamen->tanggal_mulai->locale('id');
    $selesai = $turnamen->tanggal_selesai->locale('id');
    $tabKembali = in_array($turnamen->status, ['berlangsung', 'dibuka', 'selesai'], true) ? $turnamen->status : 'selesai';
@endphp

<div class="kp">

    <section class="kp-hero">
        <a href="{{ route('kompetisi.index', ['status' => $tabKembali]) }}" class="kp-back">&larr; Semua turnamen</a>
        <div class="kp-game">
            <span>{{ $kat->game->nama_game ?? '-' }} &nbsp;/&nbsp; {{ $kat->nama_kategori ?? '-' }}</span>
            <span class="kp-status {{ $kelasStatus }}"><span class="kp-dot"></span>{{ $teksStatus }}</span>
        </div>
        <h1>{{ $turnamen->nama_turnamen }}</h1>
    </section>

    <div class="kp-facts">
        <div class="kp-fact">
            <small>Tanggal pelaksanaan</small>
            <strong>{{ $mulai->isoFormat('D MMM') }} – {{ $selesai->isoFormat('D MMM YYYY') }}</strong>
        </div>
        <div class="kp-fact">
            <small>Peserta diterima</small>
            <strong>{{ $jumlahPeserta }} dari {{ $turnamen->kuota_peserta }}</strong>
            <div class="kp-bar {{ $penuh ? 'full' : '' }}"><span style="width: {{ $persen }}%"></span></div>
        </div>
        <div class="kp-fact">
            <small>Biaya pendaftaran</small>
            <strong>{{ $turnamen->biaya_pendaftaran > 0 ? 'Rp ' . number_format($turnamen->biaya_pendaftaran, 0, ',', '.') : 'Gratis' }}</strong>
        </div>
        <div class="kp-fact">
            <small>Format peserta</small>
            <strong>{{ $format }}</strong>
        </div>
    </div>

    {{-- Status pendaftaran / ajakan daftar --}}
    @if ($pendaftaranSaya)
        <div class="kp-notice info">
            <span>
                Kamu sudah mendaftar{{ $pendaftaranSaya->nama_tim ? ' sebagai tim ' . $pendaftaranSaya->nama_tim : '' }}.
                Status pendaftaran: <strong>{{ ucfirst($pendaftaranSaya->status) }}</strong>.
            </span>
            <a href="{{ route('pendaftaran.index') }}" class="kp-btn">Lihat pendaftaran saya</a>
        </div>
    @elseif ($turnamen->status === 'dibuka' && ! $penuh)
        <div class="kp-notice cta">
            <span>Pendaftaran masih dibuka. Ketua tim mendaftarkan seluruh anggota lewat satu formulir.</span>
            <a href="{{ route('pendaftaran.create', ['turnamen_id' => $turnamen->id]) }}" class="kp-btn gold">Daftar sekarang</a>
        </div>
    @elseif ($turnamen->status === 'dibuka' && $penuh)
        <div class="kp-notice info">
            <span>Kuota turnamen ini sudah penuh, pendaftaran baru tidak bisa diterima.</span>
        </div>
    @endif

    {{-- Juara --}}
    @if ($juara->isNotEmpty())
        <h2 class="kp-section-title">Juara</h2>
        <div class="kp-podium">
            @foreach ($juara as $j)
                <div class="kp-place {{ $j->peringkat == 1 ? 'first' : '' }}">
                    <small>Juara {{ $j->peringkat }}</small>
                    <strong>{{ $j->nama_peserta }}</strong>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Jadwal & hasil --}}
    <h2 class="kp-section-title">Jadwal dan hasil pertandingan</h2>

    @forelse ($jadwal as $j)
        @php
            $selesaiMain = $j->skor_peserta_1 !== null;
            $menang1 = $selesaiMain && $j->pemenang_pendaftaran_id == $j->peserta_1_id;
            $menang2 = $selesaiMain && $j->pemenang_pendaftaran_id == $j->peserta_2_id;
            $tgl = $j->tanggal_pertandingan
                ? \Carbon\Carbon::parse($j->tanggal_pertandingan)->locale('id')->isoFormat('ddd, D MMM YYYY')
                : 'Tanggal belum ditentukan';
            $jam = $j->jam_pertandingan ? substr($j->jam_pertandingan, 0, 5) . ' WIB' : '';
        @endphp

        <div class="kp-match">
            <div class="kp-match-meta">
                <span>{{ $tgl }}{{ $jam ? ', ' . $jam : '' }}</span>
                <span>
                    @if ($j->link_pertandingan)
                        <a href="{{ $j->link_pertandingan }}" target="_blank" rel="noopener" style="color: var(--navy); font-weight: 700;">Buka link pertandingan</a>
                    @elseif ($j->lokasi)
                        {{ $j->lokasi }}
                    @else
                        Lokasi belum ditentukan
                    @endif
                </span>
            </div>

            <div class="kp-match-main">
                <div class="kp-side right {{ $menang1 ? 'winner' : '' }} {{ $j->peserta_1 ? '' : 'tbd' }}">
                    {{ $j->peserta_1 ?? 'Menunggu pemenang babak sebelumnya' }}
                    @if ($menang1) <span class="kp-win">Menang</span> @endif
                </div>

                @if ($selesaiMain)
                    <div class="kp-score">{{ $j->skor_peserta_1 }} : {{ $j->skor_peserta_2 }}</div>
                @else
                    <div class="kp-score vs">vs</div>
                @endif

                <div class="kp-side {{ $menang2 ? 'winner' : '' }} {{ $j->peserta_2 ? '' : 'tbd' }}">
                    @if ($menang2) <span class="kp-win">Menang</span> @endif
                    {{ $j->peserta_2 ?? 'Menunggu pemenang babak sebelumnya' }}
                </div>
            </div>
        </div>
    @empty
        <div class="kp-empty" style="grid-column: auto;">
            <h3>Jadwal belum tersedia</h3>
            <p>Panitia belum menyusun jadwal pertandingan untuk turnamen ini.</p>
        </div>
    @endforelse
</div>
@endsection
