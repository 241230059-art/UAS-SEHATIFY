<?php
/*
 * Tombol "Lihat Detail" di Riwayat: memastikan penilaian milik pengguna,
 * lalu membuka halaman hasil penilaian tersebut.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../logika/helpers.php';

$idPengguna = (int) ($_SESSION['id_pengguna'] ?? 0);
if ($idPengguna === 0) {
    header('Location: ../index.php?page=login');
    exit;
}

$id = (int) ($_GET['id'] ?? 0);

if ($id === 0 || !sh_penilaian_milik(sh_db(), $id, $idPengguna)) {
    header('Location: ../index.php?page=riwayat');
    exit;
}

header('Location: ../index.php?page=hasil&id=' . $id);
exit;
