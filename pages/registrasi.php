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
<h2>Buat Akun Sehatify</h2><?php pesan() ?>
<form method="post" action="proses/registrasi_proses.php"><input type="hidden" name="token" value="<?= token() ?>">
<label>Nama Lengkap<input name="nama" required maxlength="100"></label>
<label>Username<input name="username" required maxlength="50"></label>
<label>Email<input type="email" name="email" required maxlength="100"></label>
<label>Password (minimal 8 karakter)<input type="password" name="password" required minlength="8"></label>
<label>Konfirmasi Password<input type="password" name="konfirmasi" required minlength="8"></label>
<button class="tombol">Daftar</button></form>
<p>Sudah punya akun? <a href="index.php?page=login">Login</a></p>
</section><p class="hak">© <?= date('Y') ?> Sehatify</p></div>