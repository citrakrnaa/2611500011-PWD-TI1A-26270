
# P9 - Pengembangan Artefak Pertemuan 8

## Deskripsi

Sesuai instruksi, artefak bahan pertemuan 08 disalin dan dikembangkan di direktori `pertemuan-09/`. Profil dan fungsi halaman dipertahankan konsisten dengan P8, termasuk formulir GET/POST, validasi, dan tampilan responsif.

## Struktur Berkas

```text
pertemuan-09/
├── img/
│   └── foto-profil.jpg
├── index.php
├── indexGet.php
├── script.js
├── style.css
└── README.md
```

## Pengembangan

- Menyalin `index.php`, `indexGet.php`, `script.js`, `style.css`, dan gambar profil dari `pertemuan-08/`.
- Memastikan identitas pada halaman konsisten: Citra Kirana, NIM 2611500011, Teknik Informatika, semester 1, dan IPK belum tersedia.
- Mempertahankan formulir POST dengan validasi sisi peladen, session, dan pola Post-Redirect-Get (PRG).
- Mempertahankan halaman demonstrasi GET dan escaping keluaran menggunakan `htmlspecialchars()`.
- Mempertahankan navigasi responsif dan validasi formulir sisi klien dari artefak P8.

## Menjalankan

1. Jalankan Apache melalui Laragon.
2. Buka `http://localhost/pwd/2611500011-PWD-TI1A-26270/pertemuan-09/index.php`.
3. Halaman demonstrasi GET tersedia di `http://localhost/pwd/2611500011-PWD-TI1A-26270/pertemuan-09/indexGet.php`.

## Pengujian

Pengujian dilakukan pada PHP CLI dan server lokal Laragon.

- `php -l` melaporkan tidak ada kesalahan sintaks pada `index.php` dan `indexGet.php`.
- Halaman utama, halaman GET, `style.css`, `script.js`, dan gambar profil berhasil merespons HTTP 200.
- Halaman menampilkan profil Citra Kirana, program studi Teknik Informatika, semester 1, dan IPK belum tersedia.
- Parameter GET `<script>alert(1)</script>` ditampilkan sebagai teks ter-escape.
- POST valid menampilkan hasil yang diterima; URL setelah pengalihan PRG tidak memiliki query string.
- Pesan POST `<b>Mahasiswa</b>` ditampilkan sebagai teks ter-escape.
- POST tidak valid menampilkan pesan validasi untuk nama kosong, format email tidak valid, dan semester di luar rentang.

## Galat dan Perbaikan

- Saat pemeriksaan awal, direktori `pertemuan-09/` hanya berisi README kosong dan belum memiliki artefak aplikasi.
- Berkas aplikasi dan aset dari P8 disalin ke P9, kemudian diuji melalui localhost dan PHP CLI.
- Tidak ditemukan kesalahan sintaks PHP atau kegagalan pada pengujian HTTP yang dilakukan.
