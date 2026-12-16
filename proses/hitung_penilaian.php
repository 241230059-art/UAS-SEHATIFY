<?php
/*
 * Menghitung (FC + CF) dan menyimpan hasil penilaian, lalu membuka halaman hasil.
 * Pemakaian: proses/hitung_penilaian.php           (penilaian yang baru selesai, dari session)
 *            proses/hitung_penilaian.php?id=12     (penilaian tertentu milik pengguna)
 * Halaman hasil juga memanggil perhitungan ini otomatis bila belum ada hasil,
 * jadi alur dari simpan_kuesioner.php ke halaman hasil tetap jalan.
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

$db = sh_db();
$idPenilaian = (int) ($_GET['id'] ?? $_SESSION['id_penilaian'] ?? 0);

if ($idPenilaian === 0 || !sh_penilaian_milik($db, $idPenilaian, $idPengguna)) {
    header('Location: ../index.php?page=dashboard');
    exit;
}

try {
    sh_pastikan_hasil($db, $idPenilaian);
} catch (Throwable $e) {
    http_response_code(500);
    exit('Penilaian belum bisa dihitung: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

header('Location: ../index.php?page=hasil&id=' . $idPenilaian);
exit;
