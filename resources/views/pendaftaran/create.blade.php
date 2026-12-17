@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">

            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="mb-0">Pendaftaran Turnamen</h4>
                </div>

                <div class="card-body">

                    {{-- Pesan sukses --}}
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Pesan error --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali data yang dimasukkan:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form pendaftaran --}}
                    <form method="POST" action="{{ route('pendaftaran.store') }}">
                        @csrf

                        {{-- Pilihan turnamen --}}
                        <div class="mb-3">
                            <label class="form-label">Pilih Turnamen</label>

                            <select id="turnamen"
                                name="turnamen_id"
                                class="form-select"
                                required>

                                <option value="">-- Pilih Turnamen --</option>

                                @foreach ($turnamen as $t)

                                    @php
                                        $kategori = $t->kategoriKompetisi;
                                    @endphp

                                    <option value="{{ $t->id }}"
                                        data-kategori="{{ $kategori ? $kategori->nama_kategori : '' }}"
                                        data-tipe-peserta="{{ $kategori ? $kategori->tipe_peserta : '' }}"
                                        data-minimal-anggota="{{ $kategori ? $kategori->minimal_anggota : '' }}"
                                        data-maksimal-anggota="{{ $kategori ? $kategori->maksimal_anggota : '' }}"
                                        {{ old('turnamen_id') == $t->id ? 'selected' : '' }}>

                                        {{ $t->nama_turnamen }}

                                    </option>

                                @endforeach

                            </select>
                        </div>

                        {{-- Detail kategori kompetisi --}}
                        <div id="detail-turnamen" style="display: none;">
                            <p id="detail-kategori"></p>
                            <p id="detail-minimal-anggota"></p>
                            <p id="detail-maksimal-anggota"></p>
                        </div>

                        {{-- Nama tim --}}
                        <div class="mb-4"
                            id="bagian-nama-tim"
                            style="display: none;">

                            <label class="form-label">Nama Tim</label>

                            <input type="text"
                                id="nama_tim"
                                name="nama_tim"
                                class="form-control"
                                value="{{ old('nama_tim') }}"
                                placeholder="Masukkan nama tim">
                        </div>

                        <hr>

                        {{-- Data anggota --}}
                        <h5 class="mb-3" id="judul-data-anggota">
                            Data Anggota
                        </h5>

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

                                <div class="anggota-item border rounded p-3 mb-3">

                                    <h6 class="mb-3 judul-anggota">
                                        Anggota {{ $i + 1 }}
                                    </h6>

                                    <div class="mb-3">
                                        <label class="form-label label-nama-anggota">
                                            Nama Anggota
                                        </label>

                                        <input type="text"
                                            name="anggota[{{ $i }}][nama_anggota]"
                                            class="form-control"
                                            value="{{ $anggota['nama_anggota'] ?? '' }}"
                                            required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">
                                            Nomor Identitas
                                        </label>

                                        <input type="text"
                                            name="anggota[{{ $i }}][identitas_anggota]"
                                            class="form-control"
                                            value="{{ $anggota['identitas_anggota'] ?? '' }}"
                                            required>
                                    </div>

                                    <div class="mb-3 bagian-posisi">
                                        <label class="form-label">Posisi</label>

                                        <input type="text"
                                            name="anggota[{{ $i }}][posisi]"
                                            class="form-control"
                                            value="{{ $anggota['posisi'] ?? '' }}">
                                    </div>

                                    <button type="button"
                                        class="btn btn-outline-danger btn-sm tombol-hapus-anggota"
                                        onclick="hapusAnggota(this)">

                                        Hapus Anggota

                                    </button>

                                </div>

                            @endforeach

                        </div>

                        {{-- Tombol --}}
                        <div class="d-flex justify-content-between align-items-center mt-4">

                            <button type="button"
                                id="tombol-tambah-anggota"
                                class="btn btn-outline-primary"
                                onclick="tambahAnggota()">

                                + Tambah Anggota

                            </button>

                            <button type="submit" class="btn btn-primary">
                                Daftar Turnamen
                            </button>

                        </div>

                    </form>

                </div>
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

        anggotaBaru.className = 'anggota-item border rounded p-3 mb-3';

        anggotaBaru.innerHTML = `
            <h6 class="mb-3 judul-anggota">
                Anggota ${nomorAnggota + 1}
            </h6>

            <div class="mb-3">
                <label class="form-label label-nama-anggota">
                    Nama Anggota
                </label>

                <input type="text"
                    name="anggota[${nomorAnggota}][nama_anggota]"
                    class="form-control input-nama-anggota"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Identitas</label>

                <input type="text"
                    name="anggota[${nomorAnggota}][identitas_anggota]"
                    class="form-control input-identitas-anggota"
                    required>
            </div>

            <div class="mb-3 bagian-posisi">
                <label class="form-label">Posisi</label>

                <input type="text"
                    name="anggota[${nomorAnggota}][posisi]"
                    class="form-control input-posisi">
            </div>

            <button type="button"
                class="btn btn-outline-danger btn-sm tombol-hapus-anggota"
                onclick="hapusAnggota(this)">

                Hapus Anggota

            </button>
        `;

        daftar.appendChild(anggotaBaru);

        nomorAnggota++;

        if (typeof aturTombolAnggota === 'function') {
            aturTombolAnggota();
        }
    }

    // Menghapus anggota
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

            tombolTambah.style.display = 'inline-block';

            tombolHapus.forEach(function(tombol) {
                tombol.style.display = 'inline-block';
            });
        }
    }

    // Mengatur tampilan awal, termasuk ketika ada old input
    dropdownTurnamen.dispatchEvent(new Event('change'));
</script>

@endsection
