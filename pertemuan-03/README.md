# Pertemuan 3 - Formulir HTML dan CSS Dasar

## Baseline

- Halaman profil P2 digunakan sebagai dasar pengembangan.
- `pertemuan-02/index.html` disalin menjadi `pertemuan-03/index.html`.
- Foto profil disalin ke `pertemuan-03/img/foto-profil.jpg`; atribut `src` disesuaikan dengan nama berkas tersebut.
- Struktur profil, navigasi, bagian Beranda, Tentang, Kontak, dan footer dari P2 tetap dipertahankan.

## Implementasi Formulir

- Elemen yang digunakan: `form`, `label`, `input`, `textarea`, `select`, `option`, `fieldset`, `legend`, dan `button`.
- Tipe input: `text`, `email`, `number`, `date`, `radio`, dan `checkbox`.
- Setiap label memakai `for` yang sesuai dengan `id` kontrol.
- Kontrol yang dikirim memakai `name`; form memakai `action="index.html"` dan `method="get"`.
- Atribut validasi: `required`, `minlength`, `maxlength`, `min`, dan `max`. Validasi `email` juga memakai validasi bawaan `type="email"`.
- Pilihan radio memakai nama kelompok yang sama sehingga hanya satu pilihan yang dikirim. Checkbox mengirim hanya pilihan yang dicentang.

## Pengujian GET dan POST

- GET diuji melalui peramban lokal dengan data formulir yang valid. Query string menampilkan pasangan `name=value`, termasuk `jenis_pesan`, pilihan `minat`, dan `prodi`.
- Contoh encoding yang diamati: spasi menjadi `+` (`Citra+Kirana`), `+` literal menjadi `%2B`, `@` menjadi `%40`, koma menjadi `%2C`, `&` menjadi `%26`, dan `?` menjadi `%3F`.
- POST diuji terhadap server statis lokal sementara dengan `method` diubah hanya untuk pengujian. URL tidak mendapat query string dan server mengembalikan `405 Method Not Allowed`; tidak ada pemrosesan atau penyimpanan data.
- Setelah pengujian, artefak dikembalikan ke `method="get"` agar GET dan URL encoding dapat diamati. GitHub Pages tidak menjalankan pemrosesan POST.

## CSS Dasar

- Selector elemen: `body`, `header`, `main`, `footer`, dan `nav a`.
- Selector class: `.form-group` dan `.input-form`.
- Selector ID: `#about`, `#contact`, dan `#home`.
- Properti: `color`, `background-color`, `font`, `margin`, `padding`, `border`, dan `border-bottom`.
- Tidak menggunakan Flexbox, Grid, media query, framework CSS, JavaScript, atau PHP.

## Pengujian dan Perbaikan

- Galat yang ditemukan: nama foto baseline P2 adalah `foto-profil.jpeg`, sedangkan struktur P3 meminta `foto-profil.jpg`.
- Penyebab: nama/path aset P2 tidak sama dengan nama yang ditetapkan untuk artefak P3.
- Perbaikan: salin foto ke `img/foto-profil.jpg` dan sesuaikan path pada HTML.
- Hasil pengujian ulang: foto berhasil dimuat; navigasi Beranda/Tentang/Kontak bekerja; semua label terhubung ke kontrol; form kosong tertahan oleh validasi; validasi `minlength`, format email, dan batas maksimum semester teruji; GET berhasil mengirim data, radio dan checkbox muncul sesuai pilihan; CSS diterapkan.
- Pengujian POST lokal menerima respons `405 Method Not Allowed`, sesuai simulasi hosting statis tanpa pemroses sisi peladen.

## GitHub Pages

URL: https://citrakrnaa.github.io/2611500011-PWD-TI1A-26270/pertemuan-03/

Verifikasi URL publik dilakukan setelah perubahan di-push. GitHub Pages bersifat statis dan tidak memproses data formulir.
