
# P10 - Analisis Kebutuhan Data dan Dasar MySQL Satu Tabel

## Deskripsi

Pertemuan 10 melanjutkan artefak P9 tanpa mengubah hasil P9. Aplikasi formulir Kontak
dianalisis untuk menentukan delapan data yang perlu disimpan, kemudian dirancang satu
tabel MySQL dengan sembilan kolom. Basis data dibuat, data awal dimasukkan, struktur
dan data diekspor ke berkas SQL, serta hasilnya diperiksa kembali.

## Struktur Berkas

```text
pertemuan-10/
├── img/
│   └── foto-profil.jpg
├── index.php
├── indexGet.php
├── script.js
├── style.css
├── db_pwd_2611500011.sql
└── README.md
```

## Baseline dan Lingkungan

- Direktori proyek: `C:\laragon\www\pwd\2611500011-PWD-TI1A-26270\pertemuan-10`.
- Artefak `index.php`, `indexGet.php`, `script.js`, `style.css`, dan gambar profil
  disalin dari `pertemuan-09`.
- Apache dan MySQL Laragon aktif pada pemeriksaan.
- MySQL server: versi 8.0.30.
- Basis data: `db_pwd_2611500011`.
- Tabel: `tbl_kontak_2611500011`.
- Pengelolaan database dilakukan melalui MySQL CLI karena akses HTTP phpMyAdmin
  menghasilkan HTTP 403 pada konfigurasi Laragon yang tersedia.

## Analisis Kebutuhan Data

Delapan data formulir Kontak yang akan disimpan adalah:

| Data | Atribut formulir | Jenis input |
| --- | --- | --- |
| Nama lengkap | `nama` | Text |
| Email | `email` | Email |
| Semester | `semester` | Number |
| Tanggal kunjungan | `tanggal` | Date |
| Jenis pesan | `jenis_pesan` | Radio |
| Topik yang diminati | `minat[]` | Checkbox |
| Program studi | `prodi` | Select |
| Pesan | `pesan` | Textarea |

Informasi profil mahasiswa seperti NIM, nama mahasiswa, dan program studi yang
ditampilkan pada bagian profil tidak dimasukkan sebagai data formulir. Pilihan
`minat[]` disimpan dalam satu kolom sebagai teks dipisahkan koma, misalnya
`HTML, CSS`.

## Rancangan Tabel

| No. | Atribut | Tipe data | Ketentuan |
| --- | --- | --- | --- |
| 1 | `id` | `INT` | `PRIMARY KEY`, `AUTO_INCREMENT` |
| 2 | `nama` | `VARCHAR(50)` | - |
| 3 | `email` | `VARCHAR(255)` | - |
| 4 | `semester` | `TINYINT` | - |
| 5 | `tanggal` | `DATE` | - |
| 6 | `jenis_pesan` | `VARCHAR(20)` | - |
| 7 | `minat` | `VARCHAR(50)` | - |
| 8 | `prodi` | `VARCHAR(2)` | - |
| 9 | `pesan` | `VARCHAR(300)` | - |

## Implementasi Database

Basis data dan tabel dibuat dengan perintah `CREATE DATABASE`, `USE`, dan
`CREATE TABLE`. Tabel berisi sembilan kolom dan hanya `id` yang dijadikan primary
key dengan auto increment.

Data awal yang dimasukkan:

| id | nama | email | semester | tanggal | jenis_pesan | minat | prodi | pesan |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | Citra Kirana | citra@example.com | 1 | 2026-12-14 | pertanyaan | HTML, CSS | TI | Saya ingin belajar pemrograman web. |

## Ekspor Basis Data

Basis data diekspor menggunakan `mysqldump` dengan pengaturan:

- Metode: seluruh basis data (`--databases`)
- Format: SQL
- Berkas: `pertemuan-10/db_pwd_2611500011.sql`
- Ukuran hasil: 2.651 byte
- Dump memuat `CREATE DATABASE`, `CREATE TABLE`, dan `INSERT INTO`.

## Menjalankan

1. Jalankan Apache dan MySQL melalui Laragon.
2. Buka
   `http://localhost/pwd/2611500011-PWD-TI1A-26270/pertemuan-10/index.php`.
3. Import `db_pwd_2611500011.sql` melalui phpMyAdmin atau MySQL CLI bila basis data
   perlu dibuat ulang.

## Pengujian

Pengujian dilakukan pada 14 Desember 2026:

- `php -l index.php` dan `php -l indexGet.php` melaporkan tidak ada kesalahan sintaks.
- `index.php`, `indexGet.php`, `style.css`, `script.js`, dan gambar profil
  masing-masing merespons HTTP 200 melalui localhost.
- Koneksi MySQL dengan pengguna `root` berhasil.
- `DESCRIBE tbl_kontak_2611500011` menampilkan sembilan kolom sesuai rancangan.
- `id` memiliki indeks `PRI` dan atribut tambahan `auto_increment`.
- `SELECT *` menampilkan satu baris data awal dengan `id = 1`.
- Berkas SQL diperiksa dan memuat definisi tabel serta satu perintah `INSERT`.
- Berkas SQL diimpor kembali ke MySQL; hasilnya tetap memuat satu baris data yang
  sama dengan nilai awal.
- Hash SHA-256 `index.php`, `indexGet.php`, `script.js`, `style.css`, dan gambar
  profil pada P10 sama dengan berkas sumber P9.

## Galat dan Perbaikan

- Akses `http://localhost/phpmyadmin/` dan
  `http://127.0.0.1/phpmyadmin/` menghasilkan HTTP 403 karena konfigurasi Apache
  Laragon membatasi akses dengan `Require local`.
- Konfigurasi Laragon tidak diubah karena merupakan lingkungan bersama. Basis data,
  tabel, data awal, serta ekspor tetap dibuat dan diverifikasi melalui klien MySQL
  lokal.
- Tidak ditemukan galat sintaks PHP, kegagalan HTTP pada artefak aplikasi, atau
  ketidaksesuaian struktur dan data pada pengujian akhir.
