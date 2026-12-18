<?php
/*
 * Halaman Kuesioner Aktivitas Fisik
 */

$jenis = 'aktivitas';

// Pastikan pengguna sudah login
if (empty($_SESSION['id_pengguna'])) {
    pindah('login');
    exit;
}

// Pastikan sesi penilaian tersedia
if (empty($_SESSION['id_penilaian'])) {
    pindah('data_diri');
    exit;
}

// Panggil template utama
require __DIR__ . '/template_kuesioner.php';
?>