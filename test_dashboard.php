<?php
session_start();

$_SESSION['id_pengguna'] = 1;
$_SESSION['nama_lengkap'] = 'Mahasiswa';

header("Location: pages/dashboard.php");
exit;
?>