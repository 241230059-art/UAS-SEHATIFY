<?php
session_start();
require '../config/koneksi.php';
require '../includes/helpers.php';

cek_token();

$nama = trim($_POST['nama'] ?? '');
$u = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$p = $_POST['password'] ?? '';

if (!$nama || !$u || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($p) < 8) {
    pindah('registrasi', 'Lengkapi data dengan benar. Password minimal 8 karakter.');
}

if ($p !== ($_POST['konfirmasi'] ?? '')) {
    pindah('registrasi', 'Konfirmasi password tidak sama.');
}

$hash = password_hash($p, PASSWORD_DEFAULT);

try {
    $q = $conn->prepare('INSERT INTO pengguna (nama, username, email, kata_sandi) VALUES (?,?,?,?)');
    $q->bind_param('ssss', $nama, $u, $email, $hash);
    $q->execute();
} catch (mysqli_sql_exception $x) {
    pindah('registrasi', $x->getCode() === 1062 ? 'Username atau email sudah dipakai.' : 'Akun gagal disimpan.');
}

pindah('login', 'Akun berhasil dibuat. Silakan masuk.');