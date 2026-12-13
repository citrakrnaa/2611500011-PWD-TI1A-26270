
# P12 - CRUD CREATE dengan MySQLi Prepared Statement

## Deskripsi

Pertemuan 12 melanjutkan artefak P11 tanpa mengubah direktori P11. Aplikasi
dikembangkan agar formulir Kontak dapat memproses data dengan PHP, memvalidasi
masukan, menyimpan data menggunakan MySQLi Prepared Statement, dan menampilkan
hasil melalui operasi READ. Proses POST menggunakan Post-Redirect-Get (PRG),
flash message, dan old input.

## Struktur Berkas

```text
pertemuan-12/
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
  `C:\laragon\www\pwd\2611500011-PWD-TI1A-26270\pertemuan-12`.
- Seluruh artefak P11 disalin ke P12, kemudian dikembangkan pada `index.php`,
  `koneksi.php`, `script.js`, dan `style.css`.
- Apache dan MySQL Laragon aktif pada pengujian.
- PHP: versi 8.1.10 dengan ekstensi MySQLi tersedia.
- MySQL server: versi 8.0.30.
- Basis data: `db_pwd_2611500011`.
- Tabel: `tbl_kontak_2611500011`.
- phpMyAdmin tidak dapat diakses melalui HTTP karena konfigurasi Apache Laragon
  menghasilkan HTTP 403 (`Require local`). Pengujian database dilakukan melalui
  MySQL CLI agar tidak mengubah konfigurasi lingkungan bersama.

## Implementasi

### Pemrosesan dan Validasi Formulir

`index.php` menggunakan `session_start()` dan memeriksa
`$_SERVER['REQUEST_METHOD'] === 'POST'`. Nilai teks dinormalisasi menggunakan
`trim()` dan pemeriksaan `is_string()`. PHP memvalidasi:

- nama dengan panjang 3 sampai 50 karakter;
- format email menggunakan `FILTER_VALIDATE_EMAIL`;
- semester sebagai bilangan bulat 1 sampai 14;
- tanggal dengan format `YYYY-MM-DD` dan `checkdate()`;
- jenis pesan `pertanyaan` atau `saran`;
- minimal satu pilihan `HTML` atau `CSS`;
- program studi `SI` atau `TI`;
- pesan wajib diisi dengan panjang maksimal 300 karakter.

Pilihan checkbox disaring dan digabungkan menjadi teks seperti `HTML, CSS`
sebelum disimpan.

### MySQLi Prepared Statement

Kueri INSERT menggunakan delapan placeholder:

```php
$sqlInsert = 'INSERT INTO tbl_kontak_2611500011
  (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
  VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
```

Statement disiapkan dengan `mysqli_prepare()`, parameter diikat menggunakan
`mysqli_stmt_bind_param()` dengan tipe `ssisssss`, dijalankan melalui
`mysqli_stmt_execute()`, dan ditutup dengan `mysqli_stmt_close()`.

### PRG, Flash Message, dan Old Input

Setelah pemrosesan POST, aplikasi mengarahkan peramban ke
`index.php#contact` menggunakan PRG. Pesan berhasil atau gagal serta old input
disimpan di session. Pada GET berikutnya, pesan ditampilkan satu kali dan nilai
formulir dipulihkan jika proses tidak berhasil. Semua nilai yang ditampilkan
ulang diamankan menggunakan `htmlspecialchars()` melalui fungsi `bersihkan()`.

`koneksi.php` juga menetapkan charset `utf8mb4` menggunakan
`mysqli_set_charset()`.

## Ekspor Basis Data

Basis data diekspor menggunakan `mysqldump` dengan pengaturan:

- Metode: seluruh basis data (`--databases`)
- Format: SQL
- Berkas: `pertemuan-12/db_pwd_2611500011.sql`
- Ukuran hasil: 2.651 byte
- Dump memuat `CREATE DATABASE`, `CREATE TABLE`, dan `INSERT INTO`.

## Menjalankan

1. Jalankan Apache dan MySQL melalui Laragon.
2. Buka
   `http://localhost/pwd/2611500011-PWD-TI1A-26270/pertemuan-12/index.php`.
3. Isi formulir Kontak dan kirim menggunakan tombol **Kirim**.
4. Import `db_pwd_2611500011.sql` melalui phpMyAdmin atau MySQL CLI bila basis
   data perlu dibuat ulang.

## Pengujian

Pengujian dilakukan pada 14 Desember 2026:

- `php -l index.php`, `php -l koneksi.php`, dan `php -l fungsi.php` melaporkan
  tidak ada kesalahan sintaks.
- `index.php`, `indexGet.php`, `style.css`, `script.js`, dan gambar profil
  masing-masing merespons HTTP 200 melalui localhost.
- Pengujian POST tidak valid dilakukan langsung melalui HTTP tanpa melewati
  JavaScript. Nilai email tidak valid, semester 15, tanggal `2026-02-30`, dan
  pesan dengan spasi awal/akhir dikirim.
- Respons POST adalah HTTP 302 dengan lokasi `index.php#contact`.
- GET berikutnya menampilkan pesan `Alamat email tidak valid.`,
  `Semester harus berupa angka 1 sampai 14.`, dan
  `Tanggal kunjungan tidak valid.`.
- Old input dipulihkan: nama `<b>P12 Old</b>` ditampilkan sebagai
  `&lt;b&gt;P12 Old&lt;/b&gt;`, pesan tampil sebagai `Pesan lama`, dan checkbox
  HTML tetap terpilih.
- Pengujian POST valid menggunakan nama `P12 PRG O'Brien`, email
  `p12prg@example.com`, semester 2, tanggal `2026-12-14`, pilihan HTML dan CSS,
  program studi TI, serta pesan `Pesan OBrien & <b>aman</b>`.
- Respons POST adalah HTTP 302 dan GET berikutnya menampilkan
  `Data berhasil disimpan ke database.`.
- Database memuat tepat satu record uji dengan nilai yang sesuai, termasuk
  `HTML, CSS` dan pesan yang memuat apostrof serta tag HTML.
- Pesan HTML ditampilkan sebagai `Pesan OBrien &amp; &lt;b&gt;aman&lt;/b&gt;`
  dan tidak ditampilkan sebagai elemen HTML mentah.
- Reload halaman setelah redirect tidak menampilkan ulang flash message dan
  tidak menambah record baru; jumlah record uji tetap satu.
- Record uji dihapus setelah pengujian dan `AUTO_INCREMENT` dikembalikan ke 2.
- Berkas SQL diperiksa dan memuat struktur tabel serta data awal.
- Berkas SQL diimpor kembali ke MySQL; hasilnya memuat satu baris data awal,
  sembilan kolom, dan `id = 1`.
- `indexGet.php` dan gambar profil tetap sama dengan P11.

## Galat dan Perbaikan

- Akses phpMyAdmin menghasilkan HTTP 403 karena konfigurasi Apache Laragon
  membatasi akses pada host lokal. Konfigurasi lingkungan tidak diubah dan
  pengujian database tetap dilakukan melalui MySQL CLI.
- Pengujian awal validasi menggunakan pemeriksaan string pada keluaran PowerShell
  tidak selalu menangkap hasil karena keluaran native dikembalikan sebagai
  array. Pengujian diperbaiki dengan memeriksa respons langsung dan keluaran HTML
  yang ditampilkan oleh server.
- Perubahan struktur formulir menghapus `id="formFeedback"` dan menggunakan
  `data-form-feedback`. Selector JavaScript diperbarui agar validasi sisi klien
  tetap berfungsi.
- Pengujian INSERT gagal tidak dipaksakan dengan mengubah struktur tabel atau
  menghapus data praktikum. Penanganan kegagalan pada `mysqli_stmt_execute()`
  diperiksa melalui kode dan tetap menyimpan pesan gagal serta old input.
- Tidak ditemukan galat sintaks PHP, kegagalan HTTP pada artefak aplikasi, atau
  ketidaksesuaian data pada pengujian akhir.
