<?php
/*
 * Router utama Sehatify: index.php?page=NAMA
 * Alur pengguna baru: beranda -> registrasi -> login -> dashboard.
 */
session_start();
require 'config/koneksi.php';
require 'includes/helpers.php';

// Daftar halaman yang boleh dibuka. Anggota lain tinggal menambah nama di sini.
$publik = ['beranda', 'login', 'registrasi'];
$privat = ['dashboard', 'profil', 'data_diri', 'kuesioner_tidur', 'kuesioner_aktivitas', 'kuesioner_makan', 'kuesioner_minum', 'hasil', 'riwayat'];

$page = $_GET['page'] ?? 'beranda';
if (!is_string($page) || !in_array($page, array_merge($publik, $privat), true)) {
    $page = 'beranda';
}

$sudahLogin = !empty($_SESSION['id_pengguna']);

// Yang sudah login tidak perlu membuka login/registrasi lagi
if ($sudahLogin && in_array($page, ['login', 'registrasi'], true)) {
    pindah('dashboard');
}

$user = null;
$kelasBody = '';

if (in_array($page, $privat, true)) {
    require 'includes/auth_check.php';

    // Data pengguna login untuk topbar, profil, dan halaman lain
    $q = $conn->prepare('SELECT * FROM pengguna WHERE id_pengguna = ?');
    $idp = (int) $_SESSION['id_pengguna'];
    $q->bind_param('i', $idp);
    $q->execute();
    $user = $q->get_result()->fetch_assoc();

    if (!$user) { // akun sudah tidak ada
        unset($_SESSION['id_pengguna']);
        pindah('login', 'Sesi berakhir. Silakan login kembali.');
    }
    $kelasBody = 'app';
}

$file = "pages/$page.php";
include 'includes/header.php';

if ($kelasBody === 'app') {
    include 'includes/sidebar.php';
    echo '<main class="konten">';
    include 'includes/topbar.php';
    echo '<div class="isi">';
} else {
    echo '<main>';
}

if (is_file($file)) {
    include $file;
} else {
    echo '<h1>Halaman belum dibuat</h1><p>Bagian ini sedang dikerjakan.</p>';
}

echo ($kelasBody === 'app') ? '</div></main></body></html>' : '</main></body></html>';
