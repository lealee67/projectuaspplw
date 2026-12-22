# Archamp

Sistem Manajemen Kompetisi & Turnamen Esport — Tugas Project UAS PPLW.

> Mata kuliah: PPLW
> Kelompok: 5 | Dosen: Christiant Dimas Renggana, S.Kom

## Deskripsi Proyek

Archamp adalah aplikasi web berbasis Laravel untuk pengelolaan dan pendaftaran turnamen e-sports secara terstruktur, mulai dari manajemen data game, kategori kompetisi, dan turnamen, hingga alur pendaftaran peserta/tim (pola header-detail), verifikasi panitia, penyusunan jadwal & bracket single elimination, pencatatan skor pertandingan, serta penetapan juara.

## Daftar Anggota dan Pembagian Jobdesk
| Anggota | NIM | Data Master | Transaksi | Tanggung Jawab Tambahan |
|---|---|---|---|---|
| Alexandra Chetisza Avertha W | 434251098 | `games` | T1 Pendaftaran, T2 Verifikasi | Setup repo, autentikasi, RBAC, seeder akun |
|  Keyza Aluna Tsabitha | 434251099 | `kategori_kompetisi` | T3 Jadwal, T4 Hasil | Layout Blade, halaman guest, dashboard |
| Allysha Zavira Dahwanty | 434251100 | `turnamen` | T5 Penetapan Juara | Testing, laporan Query Builder, README, dokumentasi ERD |

## Alur Kerja Sistem

1. Pengelolaan Master — Panitia mengelola game, kategori kompetisi, dan turnamen.
2. T1 Pendaftaran — Ketua login, memilih turnamen, mengisi data tim/anggota (disimpan atomik dengan `DB::transaction()`).
3. T2 Verifikasi — Panitia menyetujui/menolak; status `pendaftaran` ikut diperbarui.
4. T3 Jadwal — Panitia menyusun jadwal dan bracket dari peserta yang diterima.
5. T4 Hasil — Panitia memasukkan skor; sistem mencatat pemenang, mengubah status jadwal menjadi selesai, dan meneruskan pemenang ke babak berikutnya.
6. T5 Penetapan Juara — Panitia menetapkan peringkat juara berdasarkan rekap hasil akhir.

```text
Peserta (Ketua)            Panitia
     │                        │
 Daftar (T1) ───────────► Verifikasi (T2)
                              │
                         Jadwal (T3)
                              │
                         Hasil (T4)
                              │
                       Juara (T5)
```

## ERD
```mermaid
erDiagram
    roles ||--o{ users : memiliki
    games ||--o{ kategori_kompetisi : memiliki
    kategori_kompetisi ||--o{ turnamen : digunakan
    turnamen ||--o{ pendaftaran : menerima
    users ||--o{ pendaftaran : "ketua mendaftarkan"
    pendaftaran ||--|{ detail_pendaftaran : "memiliki anggota"
    pendaftaran ||--o{ verifikasi_pendaftaran : diverifikasi
    turnamen ||--o{ verifikasi_pendaftaran : mencatat
    users ||--o{ verifikasi_pendaftaran : "panitia memverifikasi"
    turnamen ||--o{ jadwal_pertandingan : memiliki
    pendaftaran |o--o{ jadwal_pertandingan : "peserta_1 / peserta_2"
    jadwal_pertandingan |o--o{ jadwal_pertandingan : next_match
    users ||--o{ jadwal_pertandingan : "panitia menyusun"
    jadwal_pertandingan ||--o| hasil_pertandingan : "satu hasil (UNIQUE)"
    turnamen ||--o{ hasil_pertandingan : mencatat
    pendaftaran ||--o{ hasil_pertandingan : "pemenang"
    users ||--o{ hasil_pertandingan : "panitia menginput"
    turnamen ||--o{ penetapan_juara : memiliki
    pendaftaran ||--o{ penetapan_juara : "meraih peringkat"
    users ||--o{ penetapan_juara : "panitia menetapkan"

    roles {
        bigint id PK
        varchar nama_role
    }
    users {
        bigint id PK
        bigint role_id FK
        varchar nama
        varchar email
        varchar password
    }
    games {
        bigint id PK
        varchar nama_game
        varchar developer
        varchar status
    }
    kategori_kompetisi {
        bigint id PK
        bigint game_id FK
        varchar nama_kategori
        varchar tipe_peserta
        int minimal_anggota
        int maksimal_anggota
        varchar status
    }
    turnamen {
        bigint id PK
        bigint kategori_kompetisi_id FK
        varchar nama_turnamen
        date tanggal_mulai
        date tanggal_selesai
        int kuota_peserta
        decimal biaya_pendaftaran
        varchar status
    }
    pendaftaran {
        bigint id PK
        bigint turnamen_id FK
        bigint user_id FK
        varchar nama_tim
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    detail_pendaftaran {
        bigint id PK
        bigint pendaftaran_id FK
        varchar nama_anggota
        varchar identitas_anggota
        varchar posisi
    }
    verifikasi_pendaftaran {
        bigint id PK
        bigint pendaftaran_id FK
        bigint turnamen_id FK
        bigint user_id FK
        varchar keputusan
        text catatan
        timestamp created_at
    }
    jadwal_pertandingan {
        bigint id PK
        bigint turnamen_id FK
        bigint peserta_1_id FK
        bigint peserta_2_id FK
        bigint next_match_id FK
        varchar next_match_slot
        bigint user_id FK
        date tanggal_pertandingan
        time jam_pertandingan
        varchar mode_pelaksanaan
        varchar lokasi
        varchar link_pertandingan
        varchar status
        timestamp created_at
    }
    hasil_pertandingan {
        bigint id PK
        bigint jadwal_pertandingan_id FK "UNIQUE"
        bigint turnamen_id FK
        bigint pemenang_pendaftaran_id FK
        bigint user_id FK
        int skor_peserta_1
        int skor_peserta_2
        timestamp created_at
    }
    penetapan_juara {
        bigint id PK
        bigint turnamen_id FK
        bigint pendaftaran_id FK
        bigint user_id FK
        int peringkat
        timestamp created_at
    }
```

## Role & Hak Akses

| Fitur | Guest | Role 1 (Panitia) | Role 2 (Peserta) |
|---|---|---|---|
| M1 - Data Game | R | CRUD | R |
| M2 - Kategori Kompetisi | - | CRUD | R |
| M3 - Data Turnamen | R | CRUD | R |
| T1 - Pendaftaran Turnamen | - | R | CR |
| T2 - Verifikasi Pendaftaran | - | U | - |
| T3 - Jadwal Pertandingan | R | CRUD | R |
| T4 - Hasil Pertandingan | R | CRU | R |
| T5 - Penatapan Juara | - | CRU | R |
| Laporan/Rekapitulasi | - | R | - |

## Daftar Data Master dan Transaksi

| Kelompok | Tabel |
|---|---|
| Pendukung | `roles`, `users` |
| Master | `games`, `kategori_kompetisi`, `turnamen` |
| T1 | `pendaftaran`, `detail_pendaftaran` |
| T2 | `verifikasi_pendaftaran` |
| T3 | `jadwal_pertandingan` |
| T4 | `hasil_pertandingan` |
| T5 | `penetapan_juara` |

## Cara Instalisasi

1. Clone repository
git clone [https://github.com/lealee67/projectuaspplw]
cd [projectuaspplw]

2. Install dependency
composer install
npm install && npm run build   # jika memakai Vite

3. Konfigurasi environment
cp .env.example .env
php artisan key:generate

4. Atur koneksi database di .env
 ```ini
DB_DATABASE=postgres
DB_USERNAME=postgres.ticuptzpwhidllwyzswz
DB_PASSWORD=pplwanjaymabar
```

6. Konfigurasi Supabase Storage (bukti pembayaran)
Tambahkan variabel berikut ke .env
 ```ini
SUPABASE_URL=https://ticuptzpwhidllwyzswz.supabase.co
SUPABASE_SECRET_KEY=sb_secret_0CIcZ0YtqPksaJWmGf1Cpw_JF2H0YVs
SUPABASE_STORAGE_BUCKET=bukti-pembayaran
```

7. Migrasi dan seeder
php artisan migrate --seed

8. Jalankan aplikasi
php artisan serve

9. Buka http://127.0.0.1:8000.

### Catatan SSL (Windows / Laragon / XAMPP)
Jika saat upload atau membuka bukti pembayaran muncul **cURL error 60**:
1. Download `cacert.pem` dari https://curl.se/ca/cacert.pem
2. Simpan di folder SSL PHP (contoh: `C:\laragon\etc\ssl\cacert.pem`).
3. Buka `php.ini`, lalu aktifkan dan isi:
   ```ini
   curl.cainfo = "C:\laragon\etc\ssl\cacert.pem"
   openssl.cafile = "C:\laragon\etc\ssl\cacert.pem"


## Daftar Akun Seeder

| Role | Email | Password |
|---|---|---|
| Panitia | panitia@archamp.test | Panitia123! |
| Peserta | peserta@test.com | Peserta123! |

