{{-- Form keputusan verifikasi. Butuh: $pendaftaran, $penuh --}}
<form action="{{ route('verifikasi-pendaftaran.update-status', $pendaftaran) }}" method="POST">
    @csrf
    @method('PATCH')

    <div class="vp-choice">
        <label>
            <input type="radio" name="keputusan" value="diterima"
                   @checked(old('keputusan') === 'diterima') @disabled($penuh)>
            <span class="terima">Terima</span>
        </label>
        <label>
            <input type="radio" name="keputusan" value="ditolak"
                   @checked(old('keputusan') === 'ditolak')>
            <span class="tolak">Tolak</span>
        </label>
    </div>
    @error('keputusan') <div class="vp-error">{{ $message }}</div> @enderror

    <div class="vp-field">
        <label for="catatan">Catatan <small>(wajib jika ditolak)</small></label>
        <textarea name="catatan" id="catatan" rows="4" maxlength="500"
                  class="{{ $errors->has('catatan') ? 'invalid' : '' }}"
                  placeholder="Contoh: nomor identitas anggota 2 tidak valid.">{{ old('catatan') }}</textarea>
        @error('catatan') <div class="vp-error">{{ $message }}</div> @enderror
    </div>

    <div style="margin-top: 16px;">
        <button type="submit" class="vp-btn" style="width: 100%;"
                onclick="return confirm('Simpan keputusan ini? Keputusan tidak dapat diubah.')">
            Simpan keputusan
        </button>
    </div>
</form>
