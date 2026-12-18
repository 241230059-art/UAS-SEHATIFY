<nav class="nav"><a class="merek" href="index.php"><img src="assets/img/logo.png" alt="">Sehatify</a>
<a href="index.php">Beranda</a>
<span>
<?php if (empty($_SESSION['id_pengguna'])): ?>
<a href="index.php?page=login">Masuk</a> <a class="tombol" href="index.php?page=registrasi">Registrasi</a>
<?php else: ?>
<a class="tombol" href="index.php?page=dashboard">Dashboard</a>
<?php endif ?>
</span></nav>

<section class="hero">
  <div>
    <span class="label">Platform Penilaian Gaya Hidup Mahasiswa</span>
    <h1>Mulai Langkah Kecil Menuju <span>Pola Hidup Sehat</span></h1>
    <p>Kenali kebiasaan tidur, aktivitas fisik, pola makan, dan minum Anda melalui penilaian sederhana.</p>
    <a class="tombol" href="index.php?page=<?= empty($_SESSION['id_pengguna'])?'registrasi':'data_diri' ?>">Mulai Penilaian →</a>
  </div>
  <div class="hero-gambar">
    <img src="assets/img/hero-sehat.png" alt="Empat aspek pola hidup sehat">
    <span class="chip c1">🛏️ Tidur 7–8 Jam</span>
    <span class="chip c2">🥗 Gizi Seimbang</span>
    <span class="chip c3">🏃 Olahraga 30 Menit</span>
    <span class="chip c4">💧 Air &gt; 2 Liter</span>
  </div>
</section>

<section class="aspek">
  <h2>Apa yang Dinilai Sehatify?</h2>
  <p>Kami mengevaluasi pilar terpenting dalam rutinitas mahasiswa.</p>
  <div class="grid">
  <?php foreach ([
    ['🌙','Pola Tidur','Istirahat cukup untuk memulihkan daya ingat dan fokus belajar.'],
    ['🏃','Aktivitas Fisik','Tetap aktif bergerak di sela-sela jadwal kuliah.'],
    ['🍴','Pola Makan','Konsumsi makanan bergizi seimbang dengan waktu makan teratur.'],
    ['🥤','Kebiasaan Minum','Penuhi kebutuhan cairan tubuh setiap hari.']
  ] as [$ikon,$judul,$isi]): ?>
    <article class="kartu"><div class="ikon"><?= $ikon ?></div><h3><?= $judul ?></h3><p><?= $isi ?></p></article>
  <?php endforeach ?>
  </div>
</section>

<section class="edukasi kartu">
  <div><h2>Kenali Pola Hidupmu Lebih Baik</h2>
  <p>Sehatify membantu Anda mengevaluasi kebiasaan sehari-hari dan memberikan rekomendasi praktis sesuai aktivitas perkuliahan.</p></div>
  <?php if (is_file('assets/img/edukasi.png')): ?><img src="assets/img/edukasi.png" alt="Ilustrasi evaluasi kesehatan"><?php endif ?>
</section>

<footer><b>Sehatify</b>
<p>Assess Your Healthy Lifestyle.</p>
<p>Sehatify adalah alat edukasi dan bukan diagnosis medis.</p>
<p>© <?= date('Y') ?> Sehatify</p></footer>