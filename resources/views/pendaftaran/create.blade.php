@extends('layouts.app')

@section('title', 'Pendaftaran Turnamen')

@push('styles')
<style>
    .registration-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding-bottom: 30px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* HEADER - MENGIKUTI INDEX PENDAFTARAN SAYA */
    .registration-header {
        margin-bottom: 24px;
    }

    .registration-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        color: #C18A1D;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .registration-title {
        font-size: 24px;
        font-weight: 800;
        color: var(--navy);
        margin: 0;
    }

    .registration-subtitle {
        font-size: 13px;
        color: var(--muted);
        margin-top: 4px;
        margin-bottom: 0;
        line-height: 1.7;
    }

    /* CARD FORM */
    .registration-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(23, 54, 93, 0.04);
    }

    .registration-card-header {
        padding: 20px 24px;
        background: #F8FAFC;
        border-bottom: 1px solid var(--border);
    }

    .registration-card-header h4 {
        color: var(--navy);
        font-size: 16px;
        font-weight: 800;
        margin: 0;
    }

    .registration-card-header p {
        color: var(--muted);
        font-size: 12px;
        margin: 5px 0 0;
    }

    .registration-card-body {
        padding: 26px;
    }

    /* BAGIAN FORM */
    .registration-section {
        margin-bottom: 26px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }

    .section-number {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #FFF5DE;
        color: #C18A1D;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .section-heading h5 {
        color: var(--navy);
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }

    /* INPUT */
    .registration-page .form-label {
        display: block;
        color: #3B4A60;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .registration-page .form-control,
    .registration-page .form-select {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #E4E9F0;
        border-radius: 9px;
        background-color: #FFFFFF;
        color: #3B4A60;
        font-size: 13px;
        box-shadow: none;
        transition: 0.2s;
    }

    .registration-page .form-control:focus,
    .registration-page .form-select:focus {
        border-color: var(--navy);
        box-shadow: 0 0 0 3px rgba(23, 54, 93, 0.08);
        outline: none;
    }

    .registration-page .form-control::placeholder {
        color: #A4ADBA;
    }

    .form-hint {
        color: var(--muted);
        font-size: 11px;
        margin-top: 7px;
        line-height: 1.6;
    }

    .team-name-field {
    padding-top: 16px;
}

    .registration-divider {
        border: 0;
        border-top: 1px solid #EEF2F6;
        margin: 26px 0;
    }

    /* KARTU ANGGOTA */
    .anggota-item {
        padding: 20px;
        margin-bottom: 14px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: #FCFDFE;
    }

    .anggota-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .anggota-heading h6 {
        color: var(--navy);
        font-size: 13px;
        font-weight: 800;
        margin: 0;
    }

    .anggota-fields {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .anggota-fields .position-field {
        grid-column: 1 / -1;
    }

    /* TOMBOL HAPUS */
    .btn-remove-member {
        border: 1px solid #F0D2D2;
        background: #FFFFFF;
        color: #B02A37;
        padding: 7px 11px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        transition: 0.2s;
    }

    .btn-remove-member:hover {
        background: #FDECEC;
        border-color: #DC3545;
    }

    /* TOMBOL UTAMA */
    .registration-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-top: 22px;
        border-top: 1px solid #EEF2F6;
    }

    .btn-add-member {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #FFFFFF;
        color: var(--navy);
        font-size: 12px;
        font-weight: 800;
        padding: 10px 16px;
        border-radius: 10px;
        border: 1px solid var(--border);
        transition: 0.2s;
    }

    .btn-add-member:hover {
        background: #F8FAFC;
        border-color: var(--navy);
    }

    .btn-submit-registration {
        display: inline-flex;
        align-items: center;
        justify-content: center;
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

    .btn-submit-registration:hover {
        background: #FFD16F;
        color: var(--navy);
        transform: translateY(-2px);
    }

    .registration-alert {
        border-radius: 10px;
        padding: 15px 18px;
        margin-bottom: 24px;
        font-size: 12px;
    }

    .registration-alert ul {
        padding-left: 20px;
    }

    @media (max-width: 768px) {
        .registration-title {
            font-size: 22px;
        }

        .registration-card-body {
            padding: 20px;
        }

        .anggota-item {
            padding: 16px;
        }
    }

    @media (max-width: 650px) {
        .registration-wrapper {
            padding-bottom: 20px;
        }

        .anggota-fields {
            grid-template-columns: 1fr;
        }

        .anggota-fields .position-field {
            grid-column: auto;
        }

        .registration-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-add-member,
        .btn-submit-registration {
            width: 100%;
            justify-content: center;
        }

    }
</style>
@endpush

@section('title', 'Pendaftaran Turnamen')

@push('styles')
<style>
    .registration-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding-bottom: 30px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* HEADER - MENGIKUTI INDEX PENDAFTARAN SAYA */
    .registration-header {
        margin-bottom: 24px;
    }

    .registration-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        color: #C18A1D;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .registration-title {
        font-size: 24px;
        font-weight: 800;
        color: var(--navy);
        margin: 0;
    }

    .registration-subtitle {
        font-size: 13px;
        color: var(--muted);
        margin-top: 4px;
        margin-bottom: 0;
        line-height: 1.7;
    }

    /* CARD FORM */
    .registration-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(23, 54, 93, 0.04);
    }

    .registration-card-header {
        padding: 20px 24px;
        background: #F8FAFC;
        border-bottom: 1px solid var(--border);
    }

    .registration-card-header h4 {
        color: var(--navy);
        font-size: 16px;
        font-weight: 800;
        margin: 0;
    }

    .registration-card-header p {
        color: var(--muted);
        font-size: 12px;
        margin: 5px 0 0;
    }

    .registration-card-body {
        padding: 26px;
    }

    /* BAGIAN FORM */
    .registration-section {
        margin-bottom: 26px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }

    .section-number {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #FFF5DE;
        color: #C18A1D;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .section-heading h5 {
        color: var(--navy);
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }

    /* INPUT */
    .registration-page .form-label {
        display: block;
        color: #3B4A60;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .registration-page .form-control,
    .registration-page .form-select {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #E4E9F0;
        border-radius: 9px;
        background-color: #FFFFFF;
        color: #3B4A60;
        font-size: 13px;
        box-shadow: none;
        transition: 0.2s;
    }

    .registration-page .form-control:focus,
    .registration-page .form-select:focus {
        border-color: var(--navy);
        box-shadow: 0 0 0 3px rgba(23, 54, 93, 0.08);
        outline: none;
    }

    .registration-page .form-control::placeholder {
        color: #A4ADBA;
    }

    .form-hint {
        color: var(--muted);
        font-size: 11px;
        margin-top: 7px;
        line-height: 1.6;
    }

    .team-name-field {
    padding-top: 16px;
}

    .registration-divider {
        border: 0;
        border-top: 1px solid #EEF2F6;
        margin: 26px 0;
    }

    /* KARTU ANGGOTA */
    .anggota-item {
        padding: 20px;
        margin-bottom: 14px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: #FCFDFE;
    }

    .anggota-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .anggota-heading h6 {
        color: var(--navy);
        font-size: 13px;
        font-weight: 800;
        margin: 0;
    }

    .anggota-fields {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .anggota-fields .position-field {
        grid-column: 1 / -1;
    }

    /* TOMBOL HAPUS */
    .btn-remove-member {
        border: 1px solid #F0D2D2;
        background: #FFFFFF;
        color: #B02A37;
        padding: 7px 11px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        transition: 0.2s;
    }

    .btn-remove-member:hover {
        background: #FDECEC;
        border-color: #DC3545;
    }

    /* TOMBOL UTAMA */
    .registration-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-top: 22px;
        border-top: 1px solid #EEF2F6;
    }

    .btn-add-member {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #FFFFFF;
        color: var(--navy);
        font-size: 12px;
        font-weight: 800;
        padding: 10px 16px;
        border-radius: 10px;
        border: 1px solid var(--border);
        transition: 0.2s;
    }

    .btn-add-member:hover {
        background: #F8FAFC;
        border-color: var(--navy);
    }

    .btn-submit-registration {
        display: inline-flex;
        align-items: center;
        justify-content: center;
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

    .btn-submit-registration:hover {
        background: #FFD16F;
        color: var(--navy);
        transform: translateY(-2px);
    }

    .registration-alert {
        border-radius: 10px;
        padding: 15px 18px;
        margin-bottom: 24px;
        font-size: 12px;
    }

    .registration-alert ul {
        padding-left: 20px;
    }

    @media (max-width: 768px) {
        .registration-title {
            font-size: 22px;
        }

        .registration-card-body {
            padding: 20px;
        }

        .anggota-item {
            padding: 16px;
        }
    }

    @media (max-width: 650px) {
        .registration-wrapper {
            padding-bottom: 20px;
        }

        .anggota-fields {
            grid-template-columns: 1fr;
        }

        .anggota-fields .position-field {
            grid-column: auto;
        }

        .registration-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-add-member,
        .btn-submit-registration {
            width: 100%;
            justify-content: center;
        }

    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="registration-wrapper registration-page">

        {{-- HEADER --}}
        <div class="registration-header">
            <div class="registration-label">Peserta Turnamen</div>
            <h1 class="registration-title">Pendaftaran Turnamen</h1>
            <p class="registration-subtitle">
                Lengkapi informasi turnamen dan data anggota tim untuk mengikuti kompetisi ARCHAMP.
            </p>
        </div>

        <div class="registration-card">

            <div class="registration-card-header">
                <h4>Formulir Pendaftaran</h4>
                <p>Pastikan semua data yang kamu masukkan sudah benar.</p>
            </div>

            <div class="registration-card-body">

                {{-- Pesan sukses --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Pesan error --}}
                @if ($errors->any())
                    <div class="alert alert-danger registration-alert">
                        <strong>Periksa kembali data yang dimasukkan:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form pendaftaran --}}
                <form method="POST" action="{{ route('pendaftaran.store') }}">
                    @csrf

                    {{-- INFORMASI TURNAMEN --}}
                    <div class="registration-section">

                        <div class="section-heading">
                            <span class="section-number">01</span>
                            <h5>Informasi Turnamen</h5>
                        </div>

                    <div class="mb-4">
                        <label class="form-label">Pilih Turnamen</label>

                            <select name="turnamen_id" id="turnamen" class="form-select" required>
                                <option value="">-- Pilih Turnamen --</option>

                                @foreach ($turnamen as $t)
                                    @php
                                        $kategori = $t->kategoriKompetisi;
                                    @endphp

                                    <option value="{{ $t->id }}"
                                        data-kategori="{{ $kategori->nama_kategori ?? '' }}"
                                        data-tipe-peserta="{{ $kategori->tipe_peserta ?? '' }}"
                                        data-minimal-anggota="{{ $kategori->minimal_anggota ?? '' }}"
                                        data-maksimal-anggota="{{ $kategori->maksimal_anggota ?? '' }}"
                                        {{ old('turnamen_id') == $t->id ? 'selected' : '' }}>
                                        {{ $t->nama_turnamen }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="detail-turnamen" class="form-hint mb-3" style="display: none;">
                            <p id="detail-kategori"></p>
                            <p id="detail-minimal-anggota"></p>
                            <p id="detail-maksimal-anggota"></p>
                        </div>

                        <div class="team-name-field" id="bagian-nama-tim">
                            <label class="form-label">Nama Tim</label>
                            <input type="text"
                                id="nama_tim"
                                name="nama_tim"
                                class="form-control"
                                value="{{ old('nama_tim') }}"
                                placeholder="Masukkan nama tim">
                        <div class="form-hint">
                            Kosongkan jika kamu mengikuti kategori individu.
                        </div>
                    </div>

                    <hr class="registration-divider">

                    {{-- DATA ANGGOTA --}}
                    <div class="registration-section">

                        <div class="section-heading">
                            <span class="section-number">02</span>
                            <h5 id="judul-data-anggota">Data Anggota</h5>
                        </div>
                        <p class="form-hint mb-3">
                            Masukkan informasi setiap anggota yang akan mengikuti turnamen.
                        </p>

                        <div id="daftar-anggota">

                            @foreach (
                                old('anggota', [
                                    [
                                        'nama_anggota' => '',
                                        'identitas_anggota' => '',
                                        'posisi' => ''
                                    ]
                                ]) as $i => $anggota
                            )

                                <div class="anggota-item">

                                    <div class="anggota-heading">
                                        <h6 class="judul-anggota">Anggota {{ $i + 1 }}</h6>
                                        <button type="button"
                                            class="btn-remove-member tombol-hapus-anggota"
                                            onclick="hapusAnggota(this)">
                                            Hapus Anggota
                                        </button>
                                    </div>

                                    <div class="anggota-fields">

                                        <div>
                                            <label class="form-label label-nama-anggota">Nama Anggota</label>
                                            <input type="text"
                                                name="anggota[{{ $i }}][nama_anggota]"
                                                class="form-control"
                                                value="{{ $anggota['nama_anggota'] ?? '' }}"
                                                placeholder="Nama lengkap"
                                                required>
                                        </div>

                                        <div>
                                            <label class="form-label">Nomor Identitas (KTP/Kartu Pelajar)</label>
                                            <input type="text"
                                                name="anggota[{{ $i }}][identitas_anggota]"
                                                class="form-control"
                                                value="{{ $anggota['identitas_anggota'] ?? '' }}"
                                                placeholder="Masukkan nomor identitas"
                                                inputmode="numeric"
                                                pattern="[0-9]{1,16}"
                                                minlength="8"
                                                maxlength="16"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16)"
                                                required>
                                        </div>

                                        <div class="position-field bagian-posisi">
                                            <label class="form-label">Posisi</label>
                                            <input type="text"
                                                name="anggota[{{ $i }}][posisi]"
                                                class="form-control"
                                                value="{{ $anggota['posisi'] ?? '' }}"
                                                placeholder="Contoh: Captain, Support, atau kosongkan jika tidak ada">
                                        </div>

                                    </div>
                                </div>

                            @endforeach

                        </div>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="registration-actions">

                                                   <button type="button"
                            id="tombol-tambah-anggota"
                            class="btn-add-member"
                            onclick="tambahAnggota()">
                            + Tambah Anggota
                        </button>

                        <button type="submit" class="btn-submit-registration">
                            Daftar Turnamen &rarr;
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const dropdownTurnamen = document.getElementById('turnamen');
    const detailTurnamen = document.getElementById('detail-turnamen');

    // Menampilkan detail turnamen ketika pilihan berubah
    dropdownTurnamen.addEventListener('change', function() {

        const pilihan = dropdownTurnamen.selectedOptions[0];

        if (dropdownTurnamen.value === '') {
            detailTurnamen.style.display = 'none';
            aturTombolAnggota();
            return;
        }

        const kategori = pilihan.dataset.kategori;
        const minimalAnggota = pilihan.dataset.minimalAnggota;
        const maksimalAnggota = pilihan.dataset.maksimalAnggota;

        document.getElementById('detail-kategori').textContent =
            'Kategori : ' + kategori;

        document.getElementById('detail-minimal-anggota').textContent =
            'Minimal Anggota : ' + minimalAnggota;

        document.getElementById('detail-maksimal-anggota').textContent =
            'Maksimal Anggota : ' + maksimalAnggota;

        detailTurnamen.style.display = 'block';

        aturTombolAnggota();
    });

    let nomorAnggota = {{ count(old('anggota', [['nama_anggota' => '', 'identitas_anggota' => '', 'posisi' => '']])) }};

    // Menambah anggota sesuai ketentuan kategori
    function tambahAnggota() {
    const daftar = document.getElementById('daftar-anggota');
        let pilihan = dropdownTurnamen.selectedOptions[0];

        if (!daftar || !dropdownTurnamen) {
            console.error('Elemen #turnamen atau #daftar-anggota tidak ditemukan');
            return;
    }

        // Turnamen harus sudah dipilih
        if (dropdownTurnamen.value === '') {
            alert('Pilih turnamen terlebih dahulu!');
            return;
        }

        // Cek jika atribut data-maksimal-anggota kosong atau bukan angka valid
        const rawMaks = pilihan.dataset.maksimalAnggota;
        const maksimal = Number(rawMaks);

        if (!rawMaks || Number.isNaN(maksimal) || maksimal <= 0) {
            alert('Batas maksimal anggota turnamen ini belum terbaca!');
            return;
        }

        // Batas maksimal anggota
        let jumlahAnggota = daftar.querySelectorAll('.anggota-item').length;

        if (jumlahAnggota >= maksimal) {
            alert(`Jumlah anggota sudah mencapai batas maksimal (${maksimal})!`);
            return;
        }

        let anggotaBaru = document.createElement('div');

        anggotaBaru.className = 'anggota-item';

        anggotaBaru.innerHTML = `
            <div class="anggota-heading">
                <h6 class="judul-anggota">Anggota ${nomorAnggota + 1}</h6>

                <button type="button"
                    class="btn-remove-member tombol-hapus-anggota"
                    onclick="hapusAnggota(this)">
                    Hapus Anggota
                </button>
            </div>

            <div class="anggota-fields">

                <div class="mb-3">
                    <label class="form-label label-nama-anggota">Nama Anggota</label>
                    <input type="text"
                        name="anggota[${nomorAnggota}][nama_anggota]"
                        class="form-control input-nama-anggota"
                        placeholder="Nama lengkap"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Identitas</label>
                    <input type="text"
                        name="anggota[${nomorAnggota}][identitas_anggota]"
                        class="form-control input-identitas-anggota"
                        placeholder="Masukkan nomor identitas"
                        required>
                </div>

                <div class="mb-3 position-field bagian-posisi">
                    <label class="form-label">Posisi</label>
                    <input type="text"
                        name="anggota[${nomorAnggota}][posisi]"
                        class="form-control input-posisi"
                        placeholder="Contoh: Captain, Support, atau kosongkan jika tidak ada">
                </div>

            </div>
        `;

        daftar.appendChild(anggotaBaru);
        nomorAnggota++;

        if (typeof aturTombolAnggota === 'function') {
            aturTombolAnggota();
        }
    }

    function hapusAnggota(tombol) {
        let daftar = document.getElementById('daftar-anggota');
        let pilihan = dropdownTurnamen.selectedOptions[0];

        if (dropdownTurnamen.value === '') {
            alert('Pilih turnamen terlebih dahulu!');
            return;
        }

        let minimal = Number(pilihan.dataset.minimalAnggota);

        let jumlahAnggota = daftar.querySelectorAll('.anggota-item').length;

        if (jumlahAnggota > minimal) {
            tombol.closest('.anggota-item').remove();
        } else {
            alert('Jumlah anggota sudah mencapai batas minimal!');
        }
    }

    // Mengatur tampilan berdasarkan tipe peserta
    function aturTombolAnggota() {

        let bagianNamaTim = document.getElementById('bagian-nama-tim');
        let inputNamaTim = document.getElementById('nama_tim');

        let judulData = document.getElementById('judul-data-anggota');
        let judulAnggota = document.querySelectorAll('.judul-anggota');
        let labelNama = document.querySelectorAll('.label-nama-anggota');

        let tombolTambah = document.getElementById('tombol-tambah-anggota');
        let tombolHapus = document.querySelectorAll('.tombol-hapus-anggota');

        let bagianPosisi = document.querySelectorAll('.bagian-posisi');
        let inputPosisi = document.querySelectorAll('.bagian-posisi input');

        let pilihan = dropdownTurnamen.selectedOptions[0];

        // Tampilan ketika belum memilih turnamen
        if (dropdownTurnamen.value === '') {

            judulData.textContent = 'Data Pendaftar';

            judulAnggota.forEach(function(judul) {
                judul.textContent = '';
            });

            labelNama.forEach(function(label) {
                label.textContent = 'Nama Pendaftar';
            });

            bagianNamaTim.style.display = 'none';

            bagianPosisi.forEach(function(bagian) {
                bagian.style.display = 'none';
            });

            inputPosisi.forEach(function(input) {
                input.disabled = true;
            });

            tombolTambah.style.display = 'none';

            tombolHapus.forEach(function(tombol) {
                tombol.style.display = 'none';
            });

            return;
        }

        let tipePeserta = (pilihan.dataset.tipePeserta || '').toLowerCase();

        // Kategori individu
        if (tipePeserta === 'individu') {

            judulData.textContent = 'Data Pendaftar';

            judulAnggota.forEach(function(judul) {
                judul.textContent = '';
            });

            labelNama.forEach(function(label) {
                label.textContent = 'Nama Pendaftar';
            });

            bagianNamaTim.style.display = 'none';
            inputNamaTim.value = '';

            bagianPosisi.forEach(function(bagian) {
                bagian.style.display = 'none';
            });

            inputPosisi.forEach(function(input) {
                input.disabled = true;
                input.value = '';
            });

            tombolTambah.style.display = 'none';

            tombolHapus.forEach(function(tombol) {
                tombol.style.display = 'none';
            });

        } else {

            // Kategori tim
            judulData.textContent = 'Data Anggota';

            judulAnggota.forEach(function(judul, index) {
                judul.textContent = 'Anggota ' + (index + 1);
            });

            labelNama.forEach(function(label) {
                label.textContent = 'Nama Anggota';
            });

            bagianNamaTim.style.display = 'block';

            bagianPosisi.forEach(function(bagian) {
                bagian.style.display = 'block';
            });

            inputPosisi.forEach(function(input) {
                input.disabled = false;
            });

            let maksimal = Number(pilihan.dataset.maksimalAnggota);
            let jumlahAnggota = document.querySelectorAll('#daftar-anggota .anggota-item').length;

            if (jumlahAnggota >= maksimal) {
                tombolTambah.style.display = 'none';
            } else {
                tombolTambah.style.display = 'inline-flex';
            }

            tombolHapus.forEach(function(tombol) {
                tombol.style.display = 'inline-block';
            });
        }
    }

    // Mengatur tampilan awal, termasuk ketika ada old input
    dropdownTurnamen.dispatchEvent(new Event('change'));
</script>

@endsection
