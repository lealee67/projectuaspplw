@push('styles')
<style>
    .kk-narrow { max-width: 680px; }
    .kk-back { display: inline-flex; align-items: center; gap: 6px; background: #fff; color: var(--navy); border: 1px solid var(--border); border-radius: 9px; padding: 8px 14px; font-size: 13px; font-weight: 700; text-decoration: none; margin-bottom: 18px; }
    .kk-back:hover { border-color: var(--navy); background: #F8FAFC; color: var(--navy); }

    .kk-head { margin-bottom: 20px; }
    .kk-head h1 { font-size: 27px; font-weight: 800; color: var(--navy); margin: 0 0 4px; }
    .kk-sub { font-size: 13px; color: var(--muted); margin: 0; }

    .kk-card { background: #fff; border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }
    .kk-card-body { padding: 22px 24px 24px; }

    .kk-field { margin-bottom: 18px; }
    .kk-field > label { display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
    .kk-field input[type="text"] { width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 9px; font-size: 14px; font-family: inherit; color: var(--text); background: #fff; }
    .kk-field input[type="text"]:focus { outline: none; border-color: var(--navy); box-shadow: 0 0 0 3px rgba(23, 54, 93, 0.1); }
    .kk-field input.invalid { border-color: #B42318; }
    .kk-error { color: #B42318; font-size: 12px; margin-top: 5px; }
    .kk-hint { color: var(--muted); font-size: 12px; margin-top: 5px; }

    /* Pilihan status */
    .kk-choice { display: flex; gap: 10px; }
    .kk-choice label { cursor: pointer; }
    .kk-choice input { position: absolute; opacity: 0; pointer-events: none; }
    .kk-choice span { display: inline-block; padding: 9px 20px; border: 1px solid var(--border); border-radius: 9px; font-size: 13px; font-weight: 700; color: #4A5A70; background: #fff; }
    .kk-choice input:checked + span { background: #EEF3F9; border-color: var(--navy); color: var(--navy); }
    .kk-choice input:focus-visible + span { outline: 2px solid var(--gold); outline-offset: 2px; }

    .kk-form-actions { display: flex; gap: 8px; padding-top: 6px; }
    .kk-btn { display: inline-block; padding: 10px 20px; border-radius: 9px; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; font-family: inherit; background: var(--navy); color: #fff; border: 1px solid var(--navy); }
    .kk-btn:hover { background: var(--navy-dark); color: var(--gold); }
    .kk-btn.ghost { background: #fff; color: var(--navy); border-color: var(--border); }
    .kk-btn.ghost:hover { border-color: var(--navy); background: #F8FAFC; color: var(--navy); }
</style>
@endpush

@php
    $isEdit = isset($kategori);
    $nilai = fn ($kolom, $bawaan = '') => old($kolom, $isEdit ? $kategori->$kolom : $bawaan);
@endphp

<div class="kk-field">
    <label for="nama_kategori">Nama kategori</label>
    <input type="text" id="nama_kategori" name="nama_kategori" maxlength="100"
           value="{{ $nilai('nama_kategori') }}"
           placeholder="Contoh: 5 vs 5"
           class="{{ $errors->has('nama_kategori') ? 'invalid' : '' }}" autofocus>
    @error('nama_kategori') <div class="kk-error">{{ $message }}</div> @enderror
</div>

<div class="kk-field">
    <label for="tipe_peserta">Tipe Peserta</label>
    <input type="text" id="tipe_peserta" name="tipe_peserta" maxlength="100"
           value="{{ $nilai('tipe_peserta') }}"
           placeholder="Contoh: Individu / Tim"
           class="{{ $errors->has('tipe_peserta') ? 'invalid' : '' }}">
    @error('tipe_peserta') <div class="kk-error">{{ $message }}</div> @enderror
</div>

<div class="kk-field">
    <label for="minimal_anggota">Minimal Anggota</label>
    <input type="text" id="minimal_anggota" name="minimal_anggota" maxlength="100"
           value="{{ $nilai('minimal_anggota') }}"
           placeholder="Contoh: 1"
           class="{{ $errors->has('minimal_anggota') ? 'invalid' : '' }}">
    @error('minimal_anggota') <div class="kk-error">{{ $message }}</div> @enderror
</div>

<div class="kk-field">
    <label for="maksimal_anggota">Maksimal Anggota</label>
    <input type="text" id="maksimal_anggota" name="maksimal_anggota" maxlength="100"
           value="{{ $nilai('maksimal_anggota') }}"
           placeholder="Contoh: 5"
           class="{{ $errors->has('maksimal_anggota') ? 'invalid' : '' }}">
    @error('maksimal_anggota') <div class="kk-error">{{ $message }}</div> @enderror
</div>

<div class="kk-field">
    <label>Status</label>
    <div class="kk-choice">
        <label>
            <input type="radio" name="status" value="aktif" @checked($nilai('status', 'aktif') === 'aktif')>
            <span>Aktif</span>
        </label>
        <label>
            <input type="radio" name="status" value="nonaktif" @checked($nilai('status', 'aktif') === 'nonaktif')>
            <span>Nonaktif</span>
        </label>
    </div>
    @error('status') <div class="kk-error">{{ $message }}</div> @enderror
</div>

<div class="kk-form-actions">
    <button type="submit" class="kk-btn">{{ $isEdit ? 'Simpan perubahan' : 'Simpan kategori' }}</button>
    <a href="{{ route('kategori-kompetisi.index') }}" class="kk-btn ghost">Batal</a>
</div>
