{{-- Form keputusan verifikasi. Butuh: $pendaftaran, $penuh --}}
<form action="{{ route('verifikasi-pendaftaran.update-status', $pendaftaran) }}" method="POST">
    @csrf
    @method('PATCH')

    <div class="vp-choice">
        <label>
            <input type="radio" name="status" value="terdaftar"
                   @checked(old('status') === 'terdaftar') @disabled($penuh)>
            <span class="terima">Terima</span>
        </label>
        <label>
            <input type="radio" name="status" value="ditolak"
                   @checked(old('status') === 'ditolak')>
            <span class="tolak">Tolak</span>
        </label>
    </div>
    @error('status') <div class="vp-error">{{ $message }}</div> @enderror

    <div class="vp-field">
       <label for="alasan_penolakan">Alasan Penolakan <small>(wajib jika ditolak)</small></label>
        <textarea name="alasan_penolakan" id="alasan_penolakan"
                  class="{{ $errors->has('alasan_penolakan') ? 'invalid' : '' }}"
                  placeholder="Contoh: nomor identitas anggota 2 tidak valid.">{{ old('alasan_penolakan') }}</textarea>
        @error('alasan_penolakan') <div class="vp-error">{{ $message }}</div> @enderror
    </div>

    <div style="margin-top: 16px;">
        <button type="submit" class="vp-btn" style="width: 100%;"
                onclick="return confirm('Simpan keputusan ini? Keputusan tidak dapat diubah.')">
            Simpan keputusan
        </button>
    </div>
</form>
