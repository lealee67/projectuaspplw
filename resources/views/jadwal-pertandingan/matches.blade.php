{{-- Dipakai halaman Jadwal dan Hasil. Butuh: $rounds, $mode ('jadwal' atau 'hasil') --}}
@foreach ($rounds as $ronde)
    <div class="d-flex align-items-center gap-2 mt-4 mb-3">
        <h5 class="mb-0" style="color: var(--navy); font-weight: 800;">{{ $ronde['label'] }}</h5>
        <span class="badge bg-secondary">{{ $ronde['matches']->count() }} pertandingan</span>
    </div>

    @foreach ($ronde['matches'] as $m)
        @php
            $selesai = $m->hasil_id !== null;
            $lengkap = $m->peserta_1_id && $m->peserta_2_id;
            $menang1 = $selesai && $m->pemenang_pendaftaran_id == $m->peserta_1_id;
            $menang2 = $selesai && $m->pemenang_pendaftaran_id == $m->peserta_2_id;
            $tgl = \Carbon\Carbon::parse($m->tanggal_pertandingan)->locale('id')->isoFormat('ddd, D MMM YYYY');
            $jam = substr($m->jam_pertandingan, 0, 5);
        @endphp

        <div class="card mb-2">
            <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">

                <div style="flex: 1; min-width: 280px;">
                    <div style="font-size: 15px;">
                        <span class="{{ $menang1 ? 'fw-bold text-success' : '' }} {{ $m->nama_1 ? '' : 'text-muted fst-italic' }}">
                            {{ $m->nama_1 ?? 'Menunggu pemenang' }}
                        </span>
                        <span class="mx-2 fw-bold" style="color: var(--navy);">
                            {{ $selesai ? $m->skor_peserta_1 . ' : ' . $m->skor_peserta_2 : 'vs' }}
                        </span>
                        <span class="{{ $menang2 ? 'fw-bold text-success' : '' }} {{ $m->nama_2 ? '' : 'text-muted fst-italic' }}">
                            {{ $m->nama_2 ?? 'Menunggu pemenang' }}
                        </span>
                    </div>
                    <div class="text-muted" style="font-size: 12px; margin-top: 4px;">
                        {{ $tgl }}, {{ $jam }} WIB &nbsp;|&nbsp; {{ ucfirst($m->mode_pelaksanaan) }}
                        @if ($m->mode_pelaksanaan === 'offline' && $m->lokasi)
                            : {{ $m->lokasi }}
                        @elseif ($m->mode_pelaksanaan === 'online' && $m->link_pertandingan)
                            : <a href="{{ $m->link_pertandingan }}" target="_blank" rel="noopener">link pertandingan</a>
                        @endif
                    </div>
                </div>

                <div>
                    <span class="badge {{ $selesai ? 'bg-success' : 'bg-secondary' }}">
                        {{ $selesai ? 'Selesai' : 'Terjadwal' }}
                    </span>
                </div>

                <div style="min-width: 130px; text-align: right;">
                    @if ($mode === 'jadwal')
                        @if (! $selesai)
                            <a href="{{ route('jadwal-pertandingan.edit', $m->id) }}" class="btn btn-sm btn-warning">Atur jadwal</a>
                        @endif
                    @else
                        @if ($selesai)
                            <form action="{{ route('hasil-pertandingan.destroy', $m->hasil_id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Batalkan hasil pertandingan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Batalkan hasil</button>
                            </form>
                        @elseif ($lengkap)
                            <a href="{{ route('hasil-pertandingan.create', ['jadwal_id' => $m->id]) }}"
                               class="btn btn-sm" style="background: var(--gold); color: var(--navy); font-weight: 700;">Input hasil</a>
                        @else
                            <small class="text-muted">Menunggu babak sebelumnya</small>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    @endforeach
@endforeach
