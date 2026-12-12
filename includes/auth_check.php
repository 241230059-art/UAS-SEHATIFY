<?php
if (empty($_SESSION['id_pengguna'])) pindah('login', 'Silakan masuk terlebih dahulu.');
$q = $koneksi->prepare('SELECT * FROM pengguna WHERE id_pengguna=?');
$q->bind_param('i', $_SESSION['id_pengguna']); $q->execute();
$user = $q->get_result()->fetch_assoc();
if (!$user) { unset($_SESSION['id_pengguna']); pindah('login'); }
