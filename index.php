<?php
session_start();
require 'config/koneksi.php';
require 'includes/helpers.php';
// Daftar halaman yang boleh dibuka. Anggota lain tinggal menambah nama di sini.
$publik  = ['beranda','login','registrasi'];
$privat  = ['dashboard','profil','data_diri','kuesioner_tidur','kuesioner_aktivitas','kuesioner_makan','kuesioner_minum','hasil','riwayat'];
$page = $_GET['page'] ?? 'beranda';
if (!is_string($page) || !in_array($page, array_merge($publik,$privat), true)) $page = 'beranda';
if (in_array($page, $privat, true)) require 'includes/auth_check.php';
$file = "pages/$page.php";
include 'includes/header.php';
if (in_array($page, $privat, true)) {
    include 'includes/sidebar.php';
    echo '<main class="konten">'; include 'includes/topbar.php';
} else echo '<main>';
if (is_file($file)) include $file;
else echo '<h1>Halaman belum dibuat</h1><p>Bagian ini sedang dikerjakan.</p>';
echo '</main></body></html>';
