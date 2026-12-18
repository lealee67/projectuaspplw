<style>
    .archamp-form-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.4rem;
    }
    .archamp-form-control,
    .archamp-form-select {
        border: 1px solid #CBD5E1;
        border-radius: 10px;
        padding: 0.55rem 0.85rem;
        font-size: 0.925rem;
        color: #0F172A;
    }
    .archamp-form-control:focus,
    .archamp-form-select:focus {
        border-color: #0B2545;
        box-shadow: 0 0 0 0.2rem rgba(11, 37, 69, 0.12);
    }
</style>

@php
    $t = $turnamen ?? null;
    $selectedKategoriId = old(
        'kategori_kompetisi_id',
        $t->kategori_kompetisi_id ?? $t->kategori_id ?? null
    );
@endphp

<div class="row g-3">
    {{-- Nama Turnamen --}}
    <div class="col-md-6">
        <label for="nama_turnamen" class="form-label archamp-form-label">
            Nama Turnamen <span class="text-danger">*</span>
        </label>
        <input type="text"
               name="nama_turnamen"
               id="nama_turnamen"
               class="form-control archamp-form-control @error('nama_turnamen') is-invalid @enderror"
               value="{{ old('nama_turnamen', $t->nama_turnamen ?? '') }}"
               placeholder="Contoh: Mobile Legends Tournament"
               required>
        @error('nama_turnamen')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Status --}}
    <div class="col-md-6">
        <label for="status" class="form-label archamp-form-label">
            Status <span class="text-danger">*</span>
        </label>
        @php
            $currentStatus = strtolower(old('status', $t->status ?? 'dibuka'));
        @endphp
        <select name="status"
                id="status"
                class="form-select archamp-form-select @error('status') is-invalid @enderror"
                required>
            <option value="dibuka" {{ $currentStatus === 'dibuka' ? 'selected' : '' }}>Dibuka</option>
            <option value="berlangsung" {{ $currentStatus === 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
            <option value="selesai" {{ $currentStatus === 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Kategori Kompetisi (beserta Game) --}}
    <div class="col-md-6">
        <label for="kategori_kompetisi_id" class="form-label archamp-form-label">
            Game / Kategori Kompetisi <span class="text-danger">*</span>
        </label>
        <select name="kategori_kompetisi_id"
                id="kategori_kompetisi_id"
                class="form-select archamp-form-select @error('kategori_kompetisi_id') is-invalid @enderror"
                required>
            <option value="">-- Pilih Game / Kategori --</option>
            @foreach (($kategoriKompetisi ?? $kategori ?? collect()) as $kat)
                @php
                    $namaGame = $kat->game->nama_game ?? null;
                    $namaKat = $kat->nama_kategori ?? $kat->nama ?? '-';
                    $labelOpsi = $namaGame ? "{$namaGame} — {$namaKat}" : $namaKat;
                @endphp
                <option value="{{ $kat->id }}" {{ (string) $selectedKategoriId === (string) $kat->id ? 'selected' : '' }}>
                    {{ $labelOpsi }}
                </option>
            @endforeach
        </select>
        @error('kategori_kompetisi_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Kuota Peserta --}}
    <div class="col-md-6">
        <label for="kuota_peserta" class="form-label archamp-form-label">
            Kuota Peserta <span class="text-danger">*</span>
        </label>
        <input type="number"
               name="kuota_peserta"
               id="kuota_peserta"
               min="1"
               class="form-control archamp-form-control @error('kuota_peserta') is-invalid @enderror"
               value="{{ old('kuota_peserta', $t->kuota_peserta ?? '') }}"
               placeholder="Contoh: 32"
               required>
        @error('kuota_peserta')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Tanggal Mulai --}}
    <div class="col-md-6">
        <label for="tanggal_mulai" class="form-label archamp-form-label">
            Tanggal Mulai <span class="text-danger">*</span>
        </label>
        @php
            $tglMulai = old('tanggal_mulai');
            if ($tglMulai === null && !empty($t?->tanggal_mulai)) {
                $tglMulai = \Illuminate\Support\Carbon::parse($t->tanggal_mulai)->format('Y-m-d');
            }
        @endphp
        <input type="date"
               name="tanggal_mulai"
               id="tanggal_mulai"
               class="form-control archamp-form-control @error('tanggal_mulai') is-invalid @enderror"
               value="{{ $tglMulai }}"
               required>
        @error('tanggal_mulai')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Tanggal Selesai --}}
    <div class="col-md-6">
        <label for="tanggal_selesai" class="form-label archamp-form-label">
            Tanggal Selesai <span class="text-danger">*</span>
        </label>
        @php
            $tglSelesai = old('tanggal_selesai');
            if ($tglSelesai === null && !empty($t?->tanggal_selesai)) {
                $tglSelesai = \Illuminate\Support\Carbon::parse($t->tanggal_selesai)->format('Y-m-d');
            }
        @endphp
        <input type="date"
               name="tanggal_selesai"
               id="tanggal_selesai"
               class="form-control archamp-form-control @error('tanggal_selesai') is-invalid @enderror"
               value="{{ $tglSelesai }}"
               required>
        @error('tanggal_selesai')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Biaya Pendaftaran --}}
    <div class="col-md-6">
        <label for="biaya_pendaftaran" class="form-label archamp-form-label">
            Biaya Pendaftaran (Rp) <span class="text-danger">*</span>
        </label>
        <input type="number"
               name="biaya_pendaftaran"
               id="biaya_pendaftaran"
               min="0"
               step="1"
               class="form-control archamp-form-control @error('biaya_pendaftaran') is-invalid @enderror"
               value="{{ old('biaya_pendaftaran', $t->biaya_pendaftaran ?? 0) }}"
               required>
        @error('biaya_pendaftaran')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
