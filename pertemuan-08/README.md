# P8 - Pengembangan dan Sinkronisasi Artefak PHP

## Ruang Lingkup

Folder P8 diselaraskan dengan implementasi PHP terakhir pada P7 agar profil, formulir, validasi, dan tampilan konsisten. Modul atau instruksi khusus P8 tidak tersedia di folder proyek maupun unduhan saat pekerjaan ini dilakukan, jadi dokumentasi ini tidak mengasumsikan materi P8 baru.

## Struktur Berkas

```text
pertemuan-08/
├── img/
│   └── foto-profil.jpg
├── index.php
├── indexGet.php
├── script.js
├── style.css
└── README.md
```

## Pengembangan

- Menyelaraskan profil mahasiswa pada kedua halaman: Citra Kirana, NIM 2611500011, Teknik Informatika, semester 1, dan IPK belum tersedia.
- Memperbarui foto profil agar sama dengan artefak P7.
- `index.php` menyediakan formulir POST dengan validasi sisi peladen, penyimpanan session, dan pola Post-Redirect-Get (PRG).
- `indexGet.php` mendemonstrasikan penerimaan nama melalui GET dan melakukan escaping sebelum menampilkannya.
- Data formulir yang ditampilkan kembali diamankan dengan `htmlspecialchars()`.
- JavaScript menyediakan validasi sisi klien dan navigasi responsif; `style.css` mempertahankan layout responsif.

## Menjalankan

1. Jalankan Apache melalui Laragon.
2. Buka `http://localhost/pwd/2611500011-PWD-TI1A-26270/pertemuan-08/index.php`.
3. Demonstrasi GET dapat dibuka melalui `http://localhost/pwd/2611500011-PWD-TI1A-26270/pertemuan-08/indexGet.php`.

## Pengujian

Pengujian dilakukan terhadap server lokal Laragon dan PHP CLI.

- `php -l` melaporkan tidak ada kesalahan sintaks pada `index.php` dan `indexGet.php`.
- Halaman utama, halaman GET, `style.css`, `script.js`, dan gambar profil merespons HTTP 200.
- Halaman menampilkan nama, program studi Teknik Informatika, semester 1, dan IPK “Belum tersedia”.
- Parameter GET berisi `<script>alert(1)</script>` ditampilkan sebagai teks ter-escape, bukan markup HTML.
- Pengiriman POST valid menampilkan hasil yang diterima; URL hasil redirect tidak memiliki query string.
- Pesan `<b>Mahasiswa</b>` dari POST ditampilkan sebagai teks ter-escape.
- Pengiriman POST tidak valid menampilkan pesan validasi untuk nama kosong, format email tidak valid, dan semester di luar rentang.

## Galat dan Perbaikan

- Artefak awal pada folder ini menggunakan identitas yang tidak sesuai dengan profil mahasiswa dan implementasi berbeda dari P7.
- Berkas P8 disinkronkan dengan baseline P7, termasuk validasi POST, escaping keluaran, data profil, dan aset gambar.
- Uji GET dengan masukan HTML memastikan keluaran di-escape. Tidak ditemukan kesalahan sintaks PHP pada pemeriksaan akhir.
