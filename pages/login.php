<div class="auth">
<a class="chip kembali" href="index.php">← Kembali ke Beranda</a>
<section>
  <h1>Mulai Langkah Sehat, <span>Wujudkan Keseimbangan</span></h1>
  <p>Evaluasi tidur, gizi harian, aktivitas gerak, dan hidrasi mahasiswa.</p>
  <img src="assets/img/logo.png" alt="Logo Sehatify"><br>
  <span class="chip">🌙 Pola Tidur</span> <span class="chip">🏃 Aktivitas Fisik</span>
  <span class="chip">🥗 Gizi Mahasiswa</span> <span class="chip">💧 Hidrasi Terjaga</span>
</section>
<section class="kartu">
<h2>Selamat Datang Kembali!</h2><?php pesan() ?>
<form method="post" action="proses/login_proses.php"><input type="hidden" name="token" value="<?= token() ?>">
<label>Username<input name="username" required autocomplete="username"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="tombol">Masuk</button></form>
<p>Belum punya akun? <a href="index.php?page=registrasi">Daftar</a></p>
</section><p class="hak">© <?= date('Y') ?> Sehatify</p></div>