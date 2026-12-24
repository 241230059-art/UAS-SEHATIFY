<?php
/*
 * Halaman Kuesioner Kebiasaan Minum
 * Dipanggil melalui index.php
 */

$jenis = 'minum';

if (empty($_SESSION['id_pengguna'])) {
    pindah('login');
    exit;
}

if (empty($_SESSION['id_penilaian'])) {
    pindah('data_diri');
    exit;
}

require __DIR__ . '/template_kuesioner.php';
?>