<?php
// P8: demonstrasi penerimaan data menggunakan GET
if (isset($_GET['nama'])) {
  $namaGet = $_GET['nama'];
  echo '<p>Nama yang diterima: ' .
    htmlspecialchars($namaGet, ENT_QUOTES, 'UTF-8') . '</p>';
}

$nim = '2611500011';
$namaMahasiswa = 'Citra Kirana';
$programStudi = 'TI';
$tahunAkademik = '2026/2027';
$semester = 1;
$ipk = null;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = 'Pemrograman Web Dasar';
const PROFIL_GITHUB = 'citrakrnaa';

$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? 'Sesuai rentang' : 'Perlu diperiksa';

if ($semester < 3) {
  $keteranganSemester = 'Semester awal';
} elseif ($semester <= 6) {
  $keteranganSemester = 'Semester menengah';
} else {
  $keteranganSemester = 'Semester akhir';
}

$namaProdi = ($programStudi == 'SI')
  ? 'Sistem Informasi'
  : (($programStudi == 'TI') ? 'Teknik Informatika' : 'Lainnya');

switch ($programStudi) {
  case 'SI': $fokusProgramStudi = 'Sistem informasi dan proses bisnis'; break;
  case 'TI': $fokusProgramStudi = 'Komputasi dan pengembangan perangkat lunak'; break;
  default: $fokusProgramStudi = 'Belum ditentukan';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Mahasiswa - Demonstrasi GET</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <div class="header-top">
      <h1>Profil Mahasiswa</h1>
      <button class="nav-toggle" id="navToggle" type="button"
        aria-label="Buka navigasi" aria-controls="navMenu" aria-expanded="false">&#9776;</button>
    </div>
    <nav><ul id="navMenu">
      <li><a href="#home">Beranda</a></li>
      <li><a href="#about">Tentang</a></li>
      <li><a href="#contact">Kontak</a></li>
    </ul></nav>
  </header>
  <main>
    <section id="home">
      <h2>Selamat Datang</h2>
      <p>Halo, saya <strong><?= htmlspecialchars($namaMahasiswa, ENT_QUOTES, 'UTF-8') ?></strong>.
        Saya sedang mempelajari <strong><?= NAMA_MATA_KULIAH ?></strong> pada tahun akademik <?= $tahunAkademik ?>.</p>
      <img src="img/foto-profil.jpg" alt="Foto profil <?= htmlspecialchars($namaMahasiswa, ENT_QUOTES, 'UTF-8') ?>">
    </section>
    <section id="about">
      <h2>Tentang Saya</h2>
      <article>
        <h3>Profil Singkat</h3>
        <p>Program Studi: <?= $namaProdi . ' (' . $programStudi . ')' ?></p>
        <p>Fokus program studi: <?= $fokusProgramStudi ?></p>
        <p>Status mahasiswa: <?= $statusAktif ? 'Aktif' : 'Tidak aktif' ?></p>
        <p>Semester: <?= $semester . ' (' . $keteranganSemester . ')' ?></p>
        <p>Sisa semester hingga batas: <?= $sisaSemester ?></p>
        <p>Pemeriksaan rentang semester: <?= $statusSemester ?></p>
        <p>IPK: <?= $ipk === null ? 'Belum tersedia' : number_format($ipk, 2, ',', '.') ?></p>
        <p>Catatan tambahan: <?= $catatanTambahan === null ? 'Belum ada' : $catatanTambahan ?></p>
        <h3>Target Belajar (Perulangan for)</h3>
        <ol>
          <?php for ($i = 1; $i <= 5; $i++):
            $target = 'Belum dipetakan';
            if ($i === 1) $target = 'Memahami sintaks dasar PHP.';
            elseif ($i === 2) $target = 'Menggunakan variabel dan konstanta.';
            elseif ($i === 3) $target = 'Menerapkan operator dan percabangan.';
            elseif ($i === 4) $target = 'Menggunakan perulangan for dan while.';
          ?>
            <li>Target belajar ke-<?= $i ?>: <?= $target ?></li>
          <?php endfor; ?>
        </ol>
        <h3>Semester (Perulangan while):</h3>
        <ol>
          <?php $nomorSemester = 1;
          while ($nomorSemester <= $semester): ?>
            <li>Semester <?= $nomorSemester ?></li>
          <?php $nomorSemester++; endwhile; ?>
        </ol>
      </article>
    </section>
    <section id="contact">
      <h2>Kontak</h2>
      <p>Kunjungi <a target="_blank" href="https://github.com/<?= PROFIL_GITHUB ?>">profil GitHub saya</a>.</p>
      <form id="contactForm" action="indexGet.php" method="get" novalidate>
        <div class="form-group">
          <label for="nama">Nama Lengkap</label><br>
          <input class="input-form" type="text" id="nama" name="nama"
            placeholder="Masukkan nama lengkap" minlength="3" maxlength="50" required>
        </div>
        <div class="form-group">
          <label for="email">Email</label><br>
          <input class="input-form" type="email" id="email" name="email"
            placeholder="nama@email.com" required>
        </div>
        <div class="form-group">
          <label for="semester">Semester</label><br>
          <input class="input-form" type="number" id="semester" name="semester" min="1" max="14" required>
        </div>
        <div class="form-group">
          <label for="tanggal">Tanggal Kunjungan</label><br>
          <input class="input-form" type="date" id="tanggal" name="tanggal" required>
        </div>
        <div class="form-group">
          <fieldset>
            <legend>Jenis Pesan</legend>
            <input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" required>
            <label for="pertanyaan">Pertanyaan</label>
            <input type="radio" id="saran" name="jenis_pesan" value="saran">
            <label for="saran">Saran</label>
          </fieldset>
        </div>
        <div class="form-group">
          <fieldset>
            <legend>Topik yang Diminati</legend>
            <input type="checkbox" id="minat-html" name="minat" value="HTML">
            <label for="minat-html">HTML</label>
            <input type="checkbox" id="minat-css" name="minat" value="CSS">
            <label for="minat-css">CSS</label>
          </fieldset>
        </div>
        <div class="form-group">
          <label for="prodi">Program Studi</label><br>
          <select class="input-form" id="prodi" name="prodi" required>
            <option value="">-- Pilih Program Studi --</option>
            <option value="SI">Sistem Informasi</option>
            <option value="TI">Teknik Informatika</option>
          </select>
        </div>
        <div class="form-group">
          <label for="pesan">Pesan</label><br>
          <textarea class="input-form" id="pesan" name="pesan"
            maxlength="300" placeholder="Tulis pesan Anda" required></textarea>
        </div>
        <button type="submit">Kirim</button>
        <button type="reset">Batal</button>
        <p id="formFeedback"></p>
      </form>
    </section>
  </main>
  <footer>
    <p>&copy; <?= date('Y') ?> <?= $namaMahasiswa ?> [<?= $nim ?>]</p>
  </footer>
  <script src="script.js"></script>
</body>
</html>
