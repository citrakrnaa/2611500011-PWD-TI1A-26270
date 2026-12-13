
# P7 - Pemrosesan Formulir dengan PHP, Validasi Sisi Peladen, dan PRG

## Deskripsi

Pengembangan Pertemuan 7 melanjutkan artefak P6 pada direktori `pertemuan-07/`. Artefak P7 memproses formulir menggunakan PHP, membandingkan metode GET dan POST, melakukan validasi serta normalisasi di sisi peladen, mengamankan keluaran HTML, dan menerapkan session dengan pola Post-Redirect-Get (PRG).

## Struktur Berkas

```text
pertemuan-07/
├── img/
│   └── foto-profil.jpg
├── index.php
├── indexGet.php
├── script.js
├── style.css
└── README.md
```

## Pengembangan

- Artefak P6 disalin sebagai baseline P7.
- `indexGet.php` dibuat sebagai demonstrasi formulir GET.
- Formulir utama `index.php` menggunakan `method="post"` dan `action="index.php"`.
- Checkbox utama menggunakan `name="minat[]"`.
- JavaScript P5/P6 tetap dipertahankan dan disesuaikan agar mengenali checkbox `minat` serta `minat[]`.
- Setelah validasi JavaScript berhasil, `contactForm.submit()` meneruskan pengiriman formulir.
- PHP menerima nilai POST, normalisasi `trim()` diterapkan, dan validasi kelengkapan, format, rentang, serta pilihan dijalankan.
- `htmlspecialchars()` digunakan pada pesan kesalahan dan data yang ditampilkan kembali.
- `nl2br()` digunakan untuk mempertahankan baris baru pada pesan.
- `session_start()` dan `$_SESSION` digunakan untuk menyimpan pesan serta nilai formulir.
- Pola PRG digunakan untuk mengalihkan permintaan POST ke permintaan GET pada `index.php`.
- Data profil disesuaikan:
  - Nama: Citra Kirana
  - NIM: 2611500011
  - Program Studi: Teknik Informatika
  - Semester: 1
  - IPK: Belum tersedia
  - Status: Aktif
  - GitHub: citrakrnaa

## Cara Menjalankan

1. Jalankan Apache melalui Laragon.
2. Buka formulir utama:
   `http://localhost/pwd/2611500011-PWD-TI1A-26270/pertemuan-07/index.php`
3. Buka demonstrasi GET:
   `http://localhost/pwd/2611500011-PWD-TI1A-26270/pertemuan-07/indexGet.php`

## Pengujian

### Baseline dan Peladen

- Apache berhasil berjalan dan kedua halaman P7 dapat diakses melalui localhost.
- `index.php` dan `indexGet.php` mengembalikan HTTP 200.
- Berkas `style.css`, `script.js`, dan gambar profil dimuat dengan benar.
- Tidak ditemukan PHP mentah pada keluaran halaman.

### Demonstrasi GET

- URL diuji dengan parameter:
  `indexGet.php?nama=Citra`
- Hasil aktual menampilkan:
  `Nama yang diterima: Citra`
- Formulir demonstrasi menggunakan `method="get"` dan `action="indexGet.php"`.
- Data nama tampil pada URL sebagai parameter query.

### Pemrosesan POST

- Formulir utama menggunakan `method="post"`.
- Pengujian data valid dilakukan dengan:
  - Nama: Citra Kirana
  - Email: citra@atmaluhur.ac.id
  - Semester: 1
  - Tanggal: 2026-12-14
  - Jenis pesan: Pertanyaan
  - Topik: HTML dan CSS
  - Program studi: Teknik Informatika
  - Pesan: `<b>Mahasiswa</b>`
- Hasil aktual menampilkan bagian `Data yang Diterima Peladen`.
- URL setelah submit tidak memiliki parameter query dan tetap berupa `index.php`.
- Teks `<b>Mahasiswa</b>` ditampilkan sebagai teks biasa, bukan sebagai markup tebal.
- Reload halaman tetap menampilkan data yang tersimpan melalui session pada pengujian hasil valid.

### Validasi Sisi Peladen

Pengiriman POST langsung dilakukan untuk memastikan validasi PHP berjalan meskipun JavaScript tidak menjadi satu-satunya mekanisme pemeriksaan.

Hasil pengujian POST tidak valid:

- Nama kosong menampilkan `Nama lengkap wajib diisi.`
- Email `bukan-email` menampilkan `Format email tidak valid.`
- Semester `15` menampilkan `Semester harus berupa bilangan bulat antara 1 dan 14.`
- Tanggal kosong menampilkan `Tanggal kunjungan wajib diisi.`
- Jenis pesan dan program studi kosong menampilkan pesan masing-masing sebagai data kosong.
- Tidak ada checkbox yang dipilih menampilkan `Minat wajib dipilih minimal satu.`
- Pesan kosong menampilkan `Pesan wajib diisi.`
- Data pilihan kosong juga menghasilkan pesan jenis pesan/program studi tidak valid sesuai validasi PHP.

### Session dan PRG

- Permintaan POST dialihkan ke `index.php` menggunakan `header('Location: index.php')`.
- Permintaan hasil pengalihan menggunakan GET dan tidak memiliki query string.
- Nilai formulir yang valid tetap tersedia dalam session dan ditampilkan kembali setelah pengalihan.
- Reload pengujian valid tidak menampilkan permintaan pengiriman ulang POST.
- Pesan kesalahan ditampilkan sebagai flash message pada satu respons GET.
- Reload berikutnya tidak menampilkan pesan kesalahan lama karena `$_SESSION['pesanKesalahan']` dihapus menggunakan `unset()`.

### Galat dan Perbaikan

- Tidak ditemukan galat PHP atau kesalahan pemrosesan pada pengujian akhir.
- Checkbox pada P7 disesuaikan menjadi `minat[]` pada formulir POST.
- Validasi JavaScript disesuaikan untuk mengenali selector `minat` pada demonstrasi GET dan `minat[]` pada formulir POST.
- Eksekusi POST langsung berhasil melewati JavaScript dan mencapai validasi PHP.
- Tidak diperlukan perbaikan tambahan setelah pengujian hasil akhir.

## Riwayat Pengembangan

Commit dapat dicatat secara bertahap setelah perubahan P7 diuji. Contoh pesan akhir:

```text
Selesaikan pemrosesan formulir, validasi, session, dan PRG pada P7
```
