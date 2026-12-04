
<h2>Form Pendaftaran Turnamen Archamp</h2>

<<<<<<< Updated upstream
@if ($errors->any())
    @foreach ($errors->all() as $e)
        <p>{{ $e }}</p>
    @endforeach
@endif
=======
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}

        <button type="button"
            class="btn-close position-absolute top-50 end-0 translate-middle-y me-3"
            data-bs-dismiss="alert"
            aria-label="Close">
        </button>
    </div>
@endif

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
>>>>>>> Stashed changes

<form method="POST" action="/pendaftaran">
    @csrf

    <label>Pilih Turnamen</label>
    <select name="turnamen_id">
        <option value="">-- Pilih Turnamen --</option>

<<<<<<< Updated upstream
        @foreach ($turnamen as $t)
            <option value="{{ $t->id }}"
                {{ old('turnamen_id') == $t->id ? 'selected' : '' }}>
                {{ $t->nama_turnamen }}
            </option>
        @endforeach
    </select>
=======
                    {{-- pesan error --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali data yang dimasukkan:</strong>
>>>>>>> Stashed changes

    @error('turnamen_id')
        <p>{{ $message }}</p>
    @enderror

<<<<<<< Updated upstream
    <br>

    <label>Nama Tim (kosongkan jika individu)</label>
    <input type="text" name="nama_tim"
        value="{{ old('nama_tim') }}">

    @error('nama_tim')
        <p>{{ $message }}</p>
    @enderror
=======
                    {{-- form pendaftaran --}}
                    <form method="POST" action="{{ route('pendaftaran.store') }}">
                        @csrf

                        {{-- pilihan turnamen --}}
                        <div class="mb-3">
                            <label class="form-label">Pilih Turnamen</label>

                            <select id="turnamen" name="turnamen_id" class="form-select" required>
                            <option value="">-- Pilih Turnamen --</option>
>>>>>>> Stashed changes

    <br>

<<<<<<< Updated upstream
    <hr>
    <h3>Data Anggota</h3>

    <label>Nama Anggota</label>
    <input type="text" name="anggota[0][nama_anggota]"
        value="{{ old('anggota.0.nama_anggota') }}">
=======
                                @php
                                    $kategori = $kategoriKompetisi[$t->kategori_kompetisi_id] ?? null;
                                @endphp

                                <option value="{{ $t->id }}"
                                    data-kategori="{{ $kategori ? $kategori->nama_kategori : '' }}"
                                    data-tipe-peserta="{{ $kategori ? $kategori->tipe_peserta : '' }}"
                                    data-minimal-anggota="{{ $kategori ? $kategori->minimal_anggota : '' }}"
                                    data-maksimal-anggota="{{ $kategori ? $kategori->maksimal_anggota : '' }}"
                                    {{ old('turnamen_id') == $t->id ? 'selected' : '' }}>
>>>>>>> Stashed changes

    @error('anggota.0.nama_anggota')
        <p>{{ $message }}</p>
    @enderror

<<<<<<< Updated upstream
    <br>

    <label>Nomor Identitas Anggota</label>
    <input type="text" name="anggota[0][identitas_anggota]"
        value="{{ old('anggota.0.identitas_anggota') }}">
=======
                                </option>
>>>>>>> Stashed changes

    @error('anggota.0.identitas_anggota')
        <p>{{ $message }}</p>
    @enderror

<<<<<<< Updated upstream
    <br>

    <label>Posisi</label>
    <input type="text" name="anggota[0][posisi]"
        value="{{ old('anggota.0.posisi') }}">

    <br>
    <button type="submit">Daftar</button>
</form>
=======
                        {{-- detail kategori kompetisi --}}
                        <div id="detail-turnamen" style="display: none;">
                            <p id="detail-kategori"></p>
                            <p id="detail-minimal-anggota"></p>
                            <p id="detail-maksimal-anggota"></p>
                        </div>

                        {{-- nama tim --}}
                        <div class="mb-4" id="bagian-nama-tim" style="display: none;">
                            <label class="form-label">Nama Tim</label>

                            <input type="text"
                                id="nama_tim"
                                name="nama_tim"
                                class="form-control"
                                value="{{ old('nama_tim') }}"
                                placeholder=" ">
                        </div>

                        <hr>

                        {{-- data anggota --}}
                        <h5 class="mb-3" id="judul-data-anggota">Data Anggota</h5>

                        <div id="daftar-anggota">

                            @foreach (old('anggota', [['nama_anggota' => '', 'identitas_anggota' => '', 'posisi' => '']]) as $i => $anggota)

                                <div class="anggota-item border rounded p-3 mb-3">

                                    <h6 class="mb-3 judul-anggota">Anggota {{ $i + 1 }}</h6>

                                    <div class="mb-3">
                                        <label class="form-label label-nama-anggota">Nama Anggota</label>

                                        <input type="text"
                                            name="anggota[{{ $i }}][nama_anggota]"
                                            class="form-control"
                                            value="{{ $anggota['nama_anggota'] ?? '' }}"
                                            required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Nomor Identitas</label>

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

                        {{-- tombol --}}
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

        document.getElementById('detail-kategori').textContent = `Kategori : ` + kategori;
        document.getElementById('detail-minimal-anggota').textContent = `Minimal Anggota : ` + minimalAnggota;
        document.getElementById('detail-maksimal-anggota').textContent = `Maksimal Anggota : ` + maksimalAnggota;

        detailTurnamen.style.display = 'block';

        aturTombolAnggota();

    });

    aturTombolAnggota();

    let nomorAnggota = {{ count(old('anggota', [['nama_anggota' => '', 'identitas_anggota' => '', 'posisi' => '']])) }};

    // nambah anggota sesuai ketentuan kategori
    function tambahAnggota() {

        let daftar = document.getElementById('daftar-anggota');
        let pilihan = dropdownTurnamen.selectedOptions[0];

    // turnamen harus sudah dipilih
        if (dropdownTurnamen.value === '') {
            alert('Pilih turnamen terlebih dahulu!');
            return;
        }

        // batas maksimal anggota
        let maksimal = Number(pilihan.dataset.maksimalAnggota);

        // hitung anggota yang sudah ada
        let jumlahAnggota = daftar.querySelectorAll('.anggota-item').length;

        // cek jumlah anggota sudah mencapai batas atau belum
        if (jumlahAnggota >= maksimal) {
            alert('Jumlah anggota sudah mencapai batas maksimal!');
            return;
        }

        let anggotaBaru = document.createElement('div');

        anggotaBaru.className = 'anggota-item border rounded p-3 mb-3';

        anggotaBaru.innerHTML = `
            <h6 class="mb-3 judul-anggota">Anggota ${nomorAnggota + 1}</h6>

            <div class="mb-3">
                <label class="form-label  label-nama-anggota">Nama Anggota</label>
                <input type="text"
                    name="anggota[${nomorAnggota}][nama_anggota]"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Identitas</label>
                <input type="text"
                    name="anggota[${nomorAnggota}][identitas_anggota]"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3 bagian-posisi">
                <label class="form-label">Posisi</label>
                <input type="text"
                    name="anggota[${nomorAnggota}][posisi]"
                    class="form-control">
            </div>

            <button type="button"
                class="btn btn-outline-danger btn-sm tombol-hapus-anggota"
                onclick="hapusAnggota(this)">

                Hapus Anggota

            </button>
        `;

        daftar.appendChild(anggotaBaru);

        nomorAnggota++;
    }

    // hapus anggota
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

        // tampilan ketika belum memilih turnamen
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

        let tipePeserta = pilihan.dataset.tipePeserta.toLowerCase();

        // kategori individu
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

            // kategori tim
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
</script>
@endsection
>>>>>>> Stashed changes
