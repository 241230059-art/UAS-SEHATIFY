<?php
/*
 * Halaman Kuesioner Pola Tidur
 * Dipanggil melalui index.php?page=kuesioner_tidur
 */

// Tentukan jenis kuesioner
$jenis = 'tidur';

// Pastikan pengguna sudah login
if (empty($_SESSION['id_pengguna'])) {
    pindah('login');
    exit;
}

// Pastikan data penilaian sudah tersedia
if (empty($_SESSION['id_penilaian'])) {
    pindah('data_diri');
    exit;
}

// Panggil template utama kuesioner
require __DIR__ . '/template_kuesioner.php';
?>