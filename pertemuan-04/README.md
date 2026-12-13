
# Pertemuan 4 - CSS3 Layout dan Responsive Web Design

## Pengembangan

- Artefak P3 disalin ke direktori `pertemuan-04/` sebagai baseline, termasuk `index.html` dan `img/foto-profil.jpeg`.
- CSS internal dipisahkan dari `index.html` ke `style.css` dan dihubungkan dengan elemen `<link>`.
- CSS Box Model diterapkan melalui `box-sizing: border-box`, padding, border, dan margin pada elemen utama.
- Navigasi disusun dengan Flexbox; pada viewport kecil arahnya vertikal dan pada viewport desktop menjadi horizontal.
- Tata letak utama menggunakan CSS Grid dengan satu kolom secara default dan dua kolom pada viewport minimal 768px.
- Bagian Kontak membentang penuh pada layout desktop melalui `grid-column: 1 / -1`.
- Pendekatan mobile-first diterapkan menggunakan media query `@media (min-width: 768px)`.
- Tidak digunakan framework CSS, JavaScript, atau PHP.
- Commit lokal yang dibuat secara bertahap:
  - `6d15ddf` - Pisahkan CSS dari HTML pada P4
  - `386f165` - Terapkan Box Model pada P4
  - `87bccf6` - Terapkan Flexbox pada navigasi P4
  - `3730e9a` - Terapkan CSS Grid pada tata letak P4
  - `e046f00` - Terapkan desain web responsif P4
- Upaya `git push` telah dilakukan, tetapi GitHub menolak autentikasi karena kredensial saat ini tidak tersedia atau tidak mendukung autentikasi password Git.

## Pengujian

- Perangkat bergerak: viewport 375 x 812 px. Navigasi tampil vertikal, `main` memiliki satu kolom selebar 336 px, bagian Kontak mengikuti satu kolom, dan tidak ditemukan overflow horizontal.
- Desktop: viewport 1024 x 768 px. Navigasi tampil horizontal, `main` memiliki dua kolom masing-masing 484.4 px, bagian Kontak memiliki `grid-column: 1 / -1`, dan tidak ditemukan overflow horizontal.
- Galat dan perbaikan: tidak ditemukan galat tata letak pada kedua viewport yang diuji. Tidak diperlukan perbaikan layout.
- Validasi CSS: `style.css` divalidasi melalui W3C CSS Validation Service dengan profile CSS3. Hasilnya valid dengan `validity: true`, 0 error, dan 0 warning. Tidak ditemukan galat sehingga tidak diperlukan perbaikan.

## Repositori

URL GitHub: https://github.com/citrakrnaa/2611500011-PWD-TI1A-26270

GitHub Pages: https://citrakrnaa.github.io/2611500011-PWD-TI1A-26270/pertemuan-04/
