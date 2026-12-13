
# P13 - CRUD UPDATE I: Pemilihan Data dan Formulir Edit

## Deskripsi

Pertemuan 13 melanjutkan artefak P12 tanpa mengubah direktori P12. Aplikasi
dikembangkan untuk memilih satu record menggunakan primary key, memvalidasi
parameter GET, mengambil record dengan MySQLi Prepared Statement, dan
menampilkan data lama pada formulir edit. Operasi UPDATE belum diterapkan.

## Struktur Berkas

```text
pertemuan-13/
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
  `C:\laragon\www\pwd\2611500011-PWD-TI1A-26270\pertemuan-13`.
- Artefak P12 disalin ke P13, kemudian dikembangkan pada `index.php`,
  `script.js`, dan `style.css`.
- Apache dan MySQL Laragon aktif pada pengujian.
- PHP: versi 8.1.10 dengan ekstensi MySQLi tersedia.
- MySQL server: versi 8.0.30.
- Basis data: `db_pwd_2611500011`.
- Tabel: `tbl_kontak_2611500011`.
- Jumlah record saat pengujian: 1.
- Record uji: ID 1.
- phpMyAdmin tidak dapat diakses melalui HTTP karena konfigurasi Apache Laragon
  menghasilkan HTTP 403 (`Require local`). Pengujian database dilakukan melalui
  MySQL CLI agar tidak mengubah konfigurasi lingkungan bersama.

## Implementasi

### Tautan Edit dan Parameter GET

Setiap record pada bagian READ memiliki tautan:

```php
index.php?id=<?= bersihkan($data['id']) ?>#contact
```

Nilai `id` diterima melalui `$_GET`, diubah menjadi teks, dan divalidasi sebagai
bilangan bulat positif menggunakan `FILTER_VALIDATE_INT` dengan `min_range = 1`.

### Pengambilan Satu Record

Record dipilih menggunakan kueri:

```sql
SELECT * FROM tbl_kontak_2611500011 WHERE id = ?
```

Statement disiapkan dengan `mysqli_prepare()`, parameter ID diikat sebagai
integer menggunakan `mysqli_stmt_bind_param()`, dijalankan dengan
`mysqli_stmt_execute()`, dan hasilnya dibaca menggunakan
`mysqli_stmt_get_result()` serta `mysqli_fetch_assoc()`.

Aplikasi membedakan kondisi:

- ID tidak valid;
- statement atau kueri gagal;
- hasil kueri tidak dapat dibaca;
- record tidak ditemukan;
- record berhasil ditemukan.

### Prefill Formulir Edit

Variabel `$nilaiForm` dipilih dari `$dataEdit` ketika record ditemukan atau dari
`$oldInput` pada mode tambah. Data `minat` dipisahkan dengan `explode()` dan
`array_map('trim', ...)` agar checkbox dapat dipilih kembali.

Seluruh nilai input, textarea, radio, checkbox, dan select menggunakan sumber
nilai yang sesuai dan diamankan melalui `bersihkan()`. Mode edit tidak
menampilkan tombol Kirim/Batal, memiliki `onsubmit="return false;"`, dan tidak
mengaktifkan validasi JavaScript CREATE.

Tampilan data kontak juga disempurnakan menjadi kartu responsif. Halaman tetap
mempertahankan fitur CREATE dan READ dari P12.

## Ekspor Basis Data

Basis data diekspor menggunakan `mysqldump` dengan pengaturan:

- Metode: seluruh basis data (`--databases`)
- Format: SQL
- Berkas: `pertemuan-13/db_pwd_2611500011.sql`
- Ukuran hasil: 2.651 byte
- Dump memuat `CREATE DATABASE`, `CREATE TABLE`, dan `INSERT INTO`.

## Menjalankan

1. Jalankan Apache dan MySQL melalui Laragon.
2. Buka
   `http://localhost/pwd/2611500011-PWD-TI1A-26270/pertemuan-13/index.php`.
3. Pilih tautan **Edit** pada salah satu kartu kontak.
4. Import `db_pwd_2611500011.sql` melalui phpMyAdmin atau MySQL CLI bila basis
   data perlu dibuat ulang.

## Pengujian

Pengujian dilakukan pada 14 Desember 2026:

- `php -l index.php`, `php -l koneksi.php`, dan `php -l fungsi.php` melaporkan
  tidak ada kesalahan sintaks.
- `index.php`, `indexGet.php`, `style.css`, `script.js`, dan gambar profil
  masing-masing merespons HTTP 200 melalui localhost.
- Tautan Edit pada record ID 1 menghasilkan URL
  `index.php?id=1#contact`.
- Parameter `id=1` menampilkan pesan `Data berhasil ditemukan.`.
- Formulir edit memuat nama `Citra Kirana`, email `citra@example.com`,
  semester `1`, tanggal `2026-12-14`, jenis pesan `pertanyaan`, minat
  `HTML` dan `CSS`, program studi `TI`, serta pesan yang tersimpan.
- Parameter `id=abc` dan `id=0` menampilkan
  `ID data tidak valid.`; formulir edit tidak ditampilkan.
- Parameter `id=999` menampilkan
  `Data dengan ID tersebut tidak ditemukan.`; formulir edit tidak ditampilkan.
- Mode edit menampilkan keterangan bahwa penyimpanan perubahan diterapkan pada
  P14, tidak menampilkan tombol Kirim/Batal, dan memiliki
  `onsubmit="return false;"`.
- Mode tambah tetap menampilkan tombol Kirim/Batal dan validasi JavaScript
  karena hanya mode tambah yang memiliki `data-validation="contact"`.
- Pengujian CREATE P12 dilakukan dengan POST valid pada P13. Respons adalah
  HTTP 302, flash message berhasil ditampilkan, dan satu record baru muncul
  pada hasil READ.
- Record uji CREATE dihapus setelah pengujian dan `AUTO_INCREMENT` dikembalikan
  ke 2.
- Berkas SQL diperiksa dan memuat struktur tabel serta data awal.
- Berkas SQL diimpor kembali ke MySQL; hasilnya memuat satu baris data awal,
  sembilan kolom, dan `id = 1`.
- `indexGet.php`, `fungsi.php`, `koneksi.php`, dan gambar profil tetap
  konsisten dengan P12.

## Galat dan Perbaikan

- Akses phpMyAdmin menghasilkan HTTP 403 karena konfigurasi Apache Laragon
  membatasi akses pada host lokal. Konfigurasi lingkungan tidak diubah dan
  seluruh operasi database diuji melalui MySQL CLI.
- Script JavaScript awal selalu mengakses `contactForm`; pada mode edit,
  formulir tidak memiliki `data-validation="contact"` sehingga elemen tersebut
  tidak tersedia. Kode dibungkus dengan pemeriksaan `if (contactForm)` agar
  validasi JavaScript hanya dijalankan pada mode tambah.
- Tidak ditemukan galat sintaks PHP, kegagalan HTTP pada artefak aplikasi,
  ketidaksesuaian prefill, atau kegagalan pengujian CREATE pada hasil akhir.
