
# P6 - PHP Dasar dan Pemrograman Sisi Peladen

## Deskripsi

Dokumentasi pengembangan artefak P6 dengan PHP sebagai bahasa pemrograman sisi peladen. Artefak P5 disalin ke direktori `pertemuan-06/` sebagai baseline. Struktur HTML, CSS, JavaScript, navigasi responsif, dan formulir P5 dipertahankan, sedangkan halaman utama diubah menjadi `index.php`.

## Struktur Berkas

```text
pertemuan-06/
├── img/
│   └── foto-profil.jpg
├── index.php
├── script.js
├── style.css
└── README.md
```

## Pengembangan

- Artefak P5 disalin ke `pertemuan-06/` sebagai baseline.
- Berkas utama P5, `index.html`, diubah menjadi `index.php`.
- Laragon dan Apache digunakan sebagai lingkungan peladen lokal.
- PHP mendefinisikan identitas mahasiswa, nama mata kuliah, tahun akademik, program studi, semester, status IPK, status aktif, dan catatan tambahan.
- Konstanta `NAMA_MATA_KULIAH` dan `PROFIL_GITHUB` digunakan untuk menghasilkan konten dinamis.
- PHP menghitung sisa semester, memeriksa rentang semester, menentukan keterangan semester, nama program studi, status mahasiswa, dan fokus program studi.
- Percabangan `if-elseif-else`, ternary, dan `switch-case-default` diterapkan.
- Perulangan `for` menampilkan lima target belajar dan perulangan `while` menampilkan tiga nomor semester.
- `number_format()` disiapkan untuk memformat IPK jika nilainya tersedia, `date("Y")` digunakan untuk tahun footer, dan sintaks `<?= ... ?>` digunakan pada tautan GitHub serta nilai dinamis.
- Atribut formulir `action` diubah dari `index.html` menjadi `index.php`.
- JavaScript P5 tetap dipertahankan untuk navigasi responsif dan validasi sisi klien.
- Pemrosesan formulir menggunakan PHP belum diterapkan pada P6.

## Cara Menjalankan

1. Jalankan Laragon dan pastikan Apache aktif.
2. Buka proyek melalui localhost:
   `http://localhost/pwd/2611500011-PWD-TI1A-26270/pertemuan-06/index.php`
3. Pastikan `style.css`, `script.js`, dan `img/foto-profil.jpg` dapat dimuat.
4. Gunakan View Page Source (`Ctrl+U`) untuk memeriksa bahwa PHP diproses peladen dan tidak ditampilkan sebagai kode mentah.

## Pengujian

Pengujian dilakukan melalui Apache pada Laragon dan browser.

### Baseline dan Peladen Lokal

- Proses `httpd` Apache terdeteksi berjalan pada Laragon.
- Direktori P6 berada di document root Laragon pada:
  `C:\laragon\www\pwd\2611500011-PWD-TI1A-26270\pertemuan-06`
- Halaman berhasil dibuka melalui localhost:
  `http://localhost/pwd/2611500011-PWD-TI1A-26270/pertemuan-06/index.php`
- Halaman menampilkan konten HTML beserta keluaran PHP.
- Browser tidak menampilkan tag PHP mentah sebagai konten.
- `style.css`, `script.js`, dan gambar profil berhasil dimuat.

### Variabel dan Konstanta

- Nama mahasiswa ditampilkan sebagai **Citra Kirana**.
- Mata kuliah ditampilkan sebagai **Pemrograman Web Dasar**.
- Tahun akademik ditampilkan sebagai **2026/2027**.
- Tautan GitHub mengarah ke `https://github.com/citrakrnaa`.
- NIM footer ditampilkan sebagai **2611500011**.

### Operator dan Percabangan

- Dengan semester 1 dan batas semester 8, sisa semester menampilkan **7**.
- Pemeriksaan rentang menampilkan **Sesuai rentang**.
- Keterangan semester menampilkan **Semester: 1 (Semester awal)**.
- Nama program studi menampilkan **Teknik Informatika (TI)**.
- Status mahasiswa menampilkan **Aktif**.
- Switch menghasilkan fokus **Komputasi dan pengembangan perangkat lunak** untuk program studi TI.

### Perulangan dan Fungsi PHP

- Perulangan `for` menampilkan lima target belajar.
  - Target belajar ke-1 sampai ke-4 memiliki teks yang ditentukan.
  - Target belajar ke-5 menampilkan `Belum dipetakan`.
- Perulangan `while` menggunakan nilai `$semester` sebagai batas, sehingga untuk semester 1 hanya menampilkan **Semester 1**.
- Karena mahasiswa masih berada di semester 1, IPK bernilai `null` dan ditampilkan sebagai **Belum tersedia**.
- Catatan tambahan bernilai null ditampilkan sebagai **Belum ada**.
- Footer menampilkan tahun **2026**, nama mahasiswa, dan NIM.

### Formulir

- Elemen `<form>` menggunakan `action="index.php"` dan `method="get"`.
- Struktur JavaScript P5 serta atribut `novalidate` tetap dipertahankan.
- Halaman P6 belum memproses atau menyimpan data formulir menggunakan PHP.

## Galat dan Perbaikan

- Tidak ditemukan galat PHP atau kesalahan pemrosesan pada pengujian hasil akhir.
- Tidak diperlukan perbaikan kode PHP setelah pengujian hasil akhir melalui localhost.
- Pemeriksaan View Page Source memastikan PHP tidak dikirim sebagai kode sumber mentah.

## Riwayat Pengembangan

Perubahan P6 dapat dicatat melalui commit Git setelah pengujian berhasil. Contoh pesan commit:

```text
Terapkan PHP dasar pada artefak P6
```
