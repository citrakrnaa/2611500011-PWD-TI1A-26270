
# P11 - Integrasi PHP-MySQL dengan MySQLi dan Operasi READ

## Deskripsi

Pertemuan 11 melanjutkan artefak P10 tanpa mengubah direktori P10. Aplikasi
diintegrasikan dengan MySQL menggunakan ekstensi MySQLi, mengambil seluruh data
kontak melalui `SELECT`, menyimpannya ke larik asosiatif, dan menampilkannya pada
halaman web. Keluaran HTML diamankan menggunakan fungsi `bersihkan()`.

## Struktur Berkas

```text
pertemuan-11/
├── img/
│   └── foto-profil.jpg
├── index.php
├── indexGet.php
├── koneksi.php
├── fungsi.php
├── script.js
├── style.css
├── db_pwd_2611500011.sql
└── README.md
```

## Baseline dan Lingkungan

- Direktori proyek:
  `C:\laragon\www\pwd\2611500011-PWD-TI1A-26270\pertemuan-11`.
- Artefak P10 disalin ke P11, kemudian dimodifikasi pada `index.php`,
  `style.css`, dan berkas baru `koneksi.php` serta `fungsi.php`.
- Apache dan MySQL Laragon aktif pada pengujian.
- PHP: versi 8.1.10.
- Ekstensi MySQLi tersedia dan berhasil dimuat.
- MySQL server: versi 8.0.30.
- Basis data: `db_pwd_2611500011`.
- Tabel: `tbl_kontak_2611500011`.
- phpMyAdmin tidak dapat diakses melalui HTTP karena konfigurasi Apache Laragon
  menghasilkan HTTP 403 (`Require local`). Pengujian basis data dilakukan melalui
  MySQL CLI agar tidak mengubah konfigurasi lingkungan bersama.

## Implementasi

### Koneksi PHP-MySQL

`koneksi.php` menyimpan parameter koneksi berikut:

- Host: `localhost`
- Username: `root`
- Password: kosong
- Database: `db_pwd_2611500011`

Koneksi dibuat menggunakan `mysqli_connect()` dengan
`mysqli_report(MYSQLI_REPORT_OFF)`. Jika koneksi gagal, aplikasi menghentikan
eksekusi dan menampilkan pesan `Koneksi ke basis data gagal.`.

### Operasi READ

`index.php` memuat `fungsi.php` dan `koneksi.php`, kemudian menjalankan:

```php
$sql = 'SELECT * FROM tbl_kontak_2611500011';
$hasil = mysqli_query($koneksi, $sql);
```

Jika kueri gagal, aplikasi menampilkan `Kueri SELECT gagal dijalankan.`. Hasil
kueri diambil menggunakan `mysqli_fetch_assoc()` dan disimpan dalam larik
`$dataKontak`.

### Penyajian Data

Data ditampilkan menggunakan `foreach` pada elemen `<article id="hasilKontak">`.
Setiap atribut diproses oleh fungsi `bersihkan()` yang menjalankan
`htmlspecialchars()`. Atribut `pesan` juga diproses dengan `nl2br()` agar
pergantian baris tetap terlihat. Jika larik kosong, aplikasi menampilkan:

```text
Belum ada data kontak yang tersimpan.
```

## Ekspor Basis Data

Basis data diekspor menggunakan `mysqldump` dengan pengaturan:

- Metode: seluruh basis data (`--databases`)
- Format: SQL
- Berkas: `pertemuan-11/db_pwd_2611500011.sql`
- Ukuran hasil: 2.651 byte
- Dump memuat `CREATE DATABASE`, `CREATE TABLE`, dan `INSERT INTO`.

## Menjalankan

1. Jalankan Apache dan MySQL melalui Laragon.
2. Buka
   `http://localhost/pwd/2611500011-PWD-TI1A-26270/pertemuan-11/index.php`.
3. Import `db_pwd_2611500011.sql` melalui phpMyAdmin atau MySQL CLI bila basis
   data perlu dibuat ulang.

## Pengujian

Pengujian dilakukan pada 14 Desember 2026:

- `php -l index.php`, `php -l koneksi.php`, dan `php -l fungsi.php` melaporkan
  tidak ada kesalahan sintaks.
- Berkas sementara `uji_koneksi.php` menampilkan
  `Koneksi ke basis data berhasil.` dan kemudian dihapus.
- `index.php`, `indexGet.php`, `style.css`, `script.js`, dan gambar profil
  masing-masing merespons HTTP 200 melalui localhost.
- Koneksi MySQL dengan pengguna `root` berhasil.
- `SELECT *` menghasilkan satu baris data awal dengan seluruh atribut sesuai
  tabel.
- Halaman utama menampilkan nama, email, semester, tanggal, jenis pesan, minat,
  program studi, dan pesan dari basis data.
- Pengujian database tidak tersedia menggunakan nama
  `db_tidak_tersedia` menampilkan pesan `Koneksi ke basis data gagal.` setelah
  parameter dikembalikan ke `db_pwd_2611500011`.
- Pengujian kueri gagal menggunakan tabel `tbl_tabel_tidak_tersedia`
  menampilkan `Kueri SELECT gagal dijalankan.`; nama tabel kemudian dikembalikan
  ke `tbl_kontak_2611500011`.
- Seluruh baris tabel sementara dihapus untuk menguji kondisi kosong. Halaman
  menampilkan `Belum ada data kontak yang tersimpan.`; data awal kemudian
  dipulihkan.
- Baris percobaan berisi `<script>alert(1)</script>` pada nama ditambahkan
  sementara. Halaman menampilkan `&lt;script&gt;alert(1)&lt;/script&gt;` dan
  tidak memuat skrip mentah; baris percobaan kemudian dihapus.
- Berkas SQL diperiksa dan memuat struktur tabel serta data awal.
- Berkas SQL diimpor kembali ke MySQL; hasilnya memuat satu baris data yang sama
  dengan data awal.
- `indexGet.php`, `script.js`, dan gambar profil tetap sama dengan P10.

## Galat dan Perbaikan

- Akses phpMyAdmin menghasilkan HTTP 403 karena konfigurasi Apache Laragon
  membatasi akses pada host lokal. Konfigurasi lingkungan tidak diubah; seluruh
  operasi database diuji melalui MySQL CLI.
- Pengujian koneksi dengan basis data tidak tersedia menghasilkan peringatan
  MySQLi selain pesan aplikasi. Pesan kegagalan tetap eksplisit dan parameter
  koneksi dikembalikan ke basis data yang benar setelah pengujian.
- Tidak ditemukan galat sintaks PHP, kegagalan HTTP pada artefak aplikasi, atau
  ketidaksesuaian data pada pengujian akhir.
