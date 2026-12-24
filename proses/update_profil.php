<?php
session_start();
require '../config/koneksi.php';
require '../includes/helpers.php';

cek_token();
require '../includes/auth_check.php';

$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$usia = (int)($_POST['usia'] ?? 0);
$jk = $_POST['jenis_kelamin'] ?? '';

if (
    !$nama ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $usia < 18 ||
    $usia > 25 ||
    !in_array($jk, ['Laki-laki', 'Perempuan'], true)
) {
    pindah('profil&edit=1', 'Periksa kembali isian. Usia 18 sampai 25 tahun.');
}

try {
    $q = $conn->prepare('UPDATE pengguna SET nama=?, email=?, usia=?, jenis_kelamin=? WHERE id_pengguna=?');
    $q->bind_param('ssisi', $nama, $email, $usia, $jk, $_SESSION['id_pengguna']);
    $q->execute();
} catch (mysqli_sql_exception $x) {
    pindah('profil&edit=1', 'Profil gagal disimpan. Email mungkin sudah dipakai.');
}

pindah('profil', 'Profil berhasil disimpan.');