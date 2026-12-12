<?php
session_start();
require '../config/koneksi.php';
require '../includes/helpers.php';
cek_token();
$u = trim($_POST['username'] ?? '');
$q = $conn->prepare('SELECT id_pengguna, kata_sandi FROM pengguna WHERE username=?');
$q->bind_param('s', $u); $q->execute();
$data = $q->get_result()->fetch_assoc();
if (!$data || !password_verify($_POST['password'] ?? '', $data['kata_sandi'])) pindah('login', 'Username atau password salah.');
session_regenerate_id(true);
$_SESSION['id_pengguna'] = $data['id_pengguna'];
pindah('dashboard');
