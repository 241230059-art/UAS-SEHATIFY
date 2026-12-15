<?php $inisial = ''; foreach (array_slice(explode(' ', $user['nama']),0,2) as $k) $inisial .= strtoupper(substr($k,0,1)); ?>
<h1>Profil Saya</h1><p>Kelola informasi akun dan data dirimu di sini.</p><?php pesan() ?>
<section class="kartu identitas"><span class="avatar"><?= e($inisial) ?></span><h2><?= e($user['nama']) ?></h2>
<small>Bergabung sejak: <?= date('d-m-Y', strtotime($user['tanggal_daftar'])) ?></small></section>
<section class="kartu"><h2>Informasi Pribadi</h2>
<?php if (isset($_GET['edit'])): ?>
<form method="post" action="proses/update_profil.php"><input type="hidden" name="token" value="<?= token() ?>">
<label>Nama Lengkap<input name="nama" required maxlength="100" value="<?= e($user['nama']) ?>"></label>
<label>Email<input type="email" name="email" required value="<?= e($user['email']) ?>"></label>
<label>Usia<input type="number" name="usia" min="18" max="25" required value="<?= e($user['usia']) ?>"></label>
<label>Jenis Kelamin<select name="jenis_kelamin" required><option value="">Pilih</option>
<?php foreach (['Laki-laki','Perempuan'] as $j): ?><option <?= $user['jenis_kelamin']===$j?'selected':'' ?>><?= $j ?></option><?php endforeach ?></select></label>
<button class="tombol">Simpan Perubahan</button> <a href="index.php?page=profil">Batal</a></form>
<?php else: ?>
<dl class="grid dua"><?php foreach (['Nama Lengkap'=>$user['nama'],'Email Mahasiswa'=>$user['email'],'Usia'=>$user['usia']?$user['usia'].' Tahun':'Belum diisi','Jenis Kelamin'=>$user['jenis_kelamin']?:'Belum diisi'] as $l=>$v): ?>
<div><dt><?= $l ?></dt><dd><?= e($v) ?></dd></div><?php endforeach ?></dl>
<a class="tombol" href="index.php?page=profil&edit=1">Edit Profil</a>
<?php endif ?></section>
