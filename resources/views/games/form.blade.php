@push('styles')
<style>
    .gm-narrow { max-width: 680px; }
    .gm-back { display: inline-flex; align-items: center; gap: 6px; background: #fff; color: var(--navy); border: 1px solid var(--border); border-radius: 9px; padding: 8px 14px; font-size: 13px; font-weight: 700; text-decoration: none; margin-bottom: 18px; }
    .gm-back:hover { border-color: var(--navy); background: #F8FAFC; color: var(--navy); }

    .gm-head { margin-bottom: 20px; }
    .gm-head h1 { font-size: 27px; font-weight: 800; color: var(--navy); margin: 0 0 4px; }
    .gm-sub { font-size: 13px; color: var(--muted); margin: 0; }

    .gm-card { background: #fff; border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }
    .gm-card-body { padding: 22px 24px 24px; }

    .gm-field { margin-bottom: 18px; }
    .gm-field > label { display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
    .gm-field input[type="text"] { width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 9px; font-size: 14px; font-family: inherit; color: var(--text); background: #fff; }
    .gm-field input[type="text"]:focus { outline: none; border-color: var(--navy); box-shadow: 0 0 0 3px rgba(23, 54, 93, 0.1); }
    .gm-field input.invalid { border-color: #B42318; }
    .gm-error { color: #B42318; font-size: 12px; margin-top: 5px; }
    .gm-hint { color: var(--muted); font-size: 12px; margin-top: 5px; }

    /* Pilihan status */
    .gm-choice { display: flex; gap: 10px; }
    .gm-choice label { cursor: pointer; }
    .gm-choice input { position: absolute; opacity: 0; pointer-events: none; }
    .gm-choice span { display: inline-block; padding: 9px 20px; border: 1px solid var(--border); border-radius: 9px; font-size: 13px; font-weight: 700; color: #4A5A70; background: #fff; }
    .gm-choice input:checked + span { background: #EEF3F9; border-color: var(--navy); color: var(--navy); }
    .gm-choice input:focus-visible + span { outline: 2px solid var(--gold); outline-offset: 2px; }

    .gm-form-actions { display: flex; gap: 8px; padding-top: 6px; }
    .gm-btn { display: inline-block; padding: 10px 20px; border-radius: 9px; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; font-family: inherit; background: var(--navy); color: #fff; border: 1px solid var(--navy); }
    .gm-btn:hover { background: var(--navy-dark); color: var(--gold); }
    .gm-btn.ghost { background: #fff; color: var(--navy); border-color: var(--border); }
    .gm-btn.ghost:hover { border-color: var(--navy); background: #F8FAFC; color: var(--navy); }
</style>
@endpush

@php
    $isEdit = isset($game);
    $nilai = fn ($kolom, $bawaan = '') => old($kolom, $isEdit ? $game->$kolom : $bawaan);
@endphp

<div class="gm-field">
    <label for="nama_game">Nama game</label>
    <input type="text" id="nama_game" name="nama_game" maxlength="100"
           value="{{ $nilai('nama_game') }}"
           placeholder="Contoh: Mobile Legends"
           class="{{ $errors->has('nama_game') ? 'invalid' : '' }}" autofocus>
    @error('nama_game') <div class="gm-error">{{ $message }}</div> @enderror
</div>

<div class="gm-field">
    <label for="developer">Developer</label>
    <input type="text" id="developer" name="developer" maxlength="100"
           value="{{ $nilai('developer') }}"
           placeholder="Contoh: Moonton"
           class="{{ $errors->has('developer') ? 'invalid' : '' }}">
    @error('developer') <div class="gm-error">{{ $message }}</div> @enderror
</div>

<div class="gm-field">
    <label>Status</label>
    <div class="gm-choice">
        <label>
            <input type="radio" name="status" value="aktif" @checked($nilai('status', 'aktif') === 'aktif')>
            <span>Aktif</span>
        </label>
        <label>
            <input type="radio" name="status" value="nonaktif" @checked($nilai('status', 'aktif') === 'nonaktif')>
            <span>Nonaktif</span>
        </label>
    </div>
    @error('status') <div class="gm-error">{{ $message }}</div> @enderror
</div>

<div class="gm-form-actions">
    <button type="submit" class="gm-btn">{{ $isEdit ? 'Simpan perubahan' : 'Simpan game' }}</button>
    <a href="{{ route('games.index') }}" class="gm-btn ghost">Batal</a>
</div>
