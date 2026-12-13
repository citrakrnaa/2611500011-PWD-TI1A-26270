
# P5 - JavaScript Dasar, DOM, Event, dan Validasi Sisi Klien

## Deskripsi

Dokumentasi pengembangan halaman web pada Pertemuan 5. Artefak P4 disalin ke direktori `pertemuan-05/` sebagai baseline, kemudian dikembangkan dengan hamburger menu responsif, penanganan event, validasi formulir sisi klien, dan umpan balik pengguna.

## Struktur Berkas

```text
pertemuan-05/
├── img/
│   └── foto-profil.jpg
├── index.html
├── style.css
├── script.js
└── README.md
```

## Pengembangan

- Artefak P4 disalin ke `pertemuan-05/` sebagai baseline.
- Elemen navigasi diberi tombol hamburger dengan ID `navToggle` dan daftar menu dengan ID `navMenu`.
- `script.js` dihubungkan ke `index.html` sebelum penutup `body`.
- Event `click` menambahkan atau menghapus class `nav-open` serta memperbarui `aria-expanded` dan `aria-label`.
- CSS responsif mempertahankan navigasi vertikal pada layar kecil dan horizontal pada viewport minimal 768 px.
- Formulir diberi ID `contactForm`, atribut `novalidate`, dan elemen `formFeedback`.
- Validasi JavaScript diterapkan pada nama, email, semester, tanggal, jenis pesan, topik, program studi, dan pesan.
- Event `input` dan `reset` menghapus umpan balik lama.

## Cara Menjalankan

1. Buka `pertemuan-05/index.html` menggunakan peramban atau Live Server.
2. Pastikan `style.css`, `script.js`, dan `img/foto-profil.jpg` dapat dimuat.
3. Buka Browser DevTools pada tab Console untuk memeriksa galat JavaScript.

## Pengujian

Pengujian dilakukan melalui browser pada halaman P5 dan diperiksa menggunakan Playwright serta Browser DevTools.

### Interaksi Navigasi

- Viewport 375 x 812:
  - `navMenu` awal memiliki `display: none`.
  - Tombol navigasi memiliki `display: block`.
  - `aria-expanded` awal bernilai `false`.
  - Klik pertama menambahkan class `nav-open`, menampilkan menu, mengubah `aria-expanded` menjadi `true`, dan `aria-label` menjadi `Tutup navigasi`.
  - Klik kedua menghapus class `nav-open`, menyembunyikan menu, mengubah `aria-expanded` menjadi `false`, dan `aria-label` menjadi `Buka navigasi`.
- Viewport 1024 x 768:
  - `navMenu` memiliki `display: flex` dan `flex-direction: row`.
  - Tombol navigasi memiliki `display: none`.
- Status: berhasil.

### Validasi Formulir

Pengujian dilakukan dengan mengubah satu kondisi pada satu waktu:

| Kasus | Hasil Aktual | Status |
|---|---|---|
| Formulir kosong | Muncul `Nama lengkap harus diisi 3 sampai 50 karakter.` | Berhasil |
| Nama `Al` | Muncul `Nama lengkap harus diisi 3 sampai 50 karakter.` | Berhasil |
| Email `a@s` | Muncul `Masukkan alamat email yang valid.` | Berhasil |
| Semester `15` | Muncul `Semester harus diisi dengan angka 1 sampai 14.` | Berhasil |
| Tanggal kosong | Muncul `Tanggal kunjungan harus diisi.` | Berhasil |
| Jenis pesan belum dipilih | Muncul `Pilih jenis pesan.` | Berhasil |
| Tidak ada checkbox topik terpilih | Muncul `Pilih minimal satu topik yang diminati.` | Berhasil |
| Program studi belum dipilih | Muncul `Pilih program studi.` | Berhasil |
| Pesan berisi spasi | Muncul `Pesan harus diisi.` | Berhasil |
| Pesan tepat 300 karakter | Muncul `Form berhasil divalidasi.` | Berhasil |
| Pesan 301 karakter melalui pengaturan nilai programatik | Muncul `Pesan maksimal 300 karakter.` | Berhasil |
| Seluruh data valid | Muncul `Form berhasil divalidasi.` | Berhasil |

Pengujian tambahan:

- Setelah pesan muncul, mengubah masukan mengosongkan teks `formFeedback`.
- Menekan tombol reset mengosongkan teks `formFeedback`.
- URL halaman tetap pada `pertemuan-05/index.html` setelah submit, sehingga tidak terjadi perpindahan halaman.
- Console browser tidak menampilkan galat JavaScript atau page error selama pengujian.
- Pesan `Form berhasil divalidasi.` hanya menyatakan bahwa semua pemeriksaan JavaScript sisi klien telah dilewati.
- Data belum dikirim ke peladen atau disimpan ke basis data pada P5.

### Galat dan Perbaikan

- Tidak ditemukan galat JavaScript baru setelah implementasi P5 diuji.
- Pengujian radio button menggunakan reset formulir dan memastikan tidak ada radio terpilih sebelum submit.
- Tidak diperlukan perbaikan kode setelah pengujian matriks validasi utama dan pengujian navigasi responsif.

## Riwayat Pengembangan

- Ditambahkan baseline P4 pada `pertemuan-05/`.
- Ditambahkan struktur navigasi responsif dan JavaScript navigasi.
- Ditambahkan validasi formulir, umpan balik, dan event input/reset.
