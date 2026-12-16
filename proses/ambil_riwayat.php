<?php
/*
 * Endpoint JSON riwayat penilaian pengguna yang login.
 * Parameter opsional: tanggal=YYYY-MM-DD, urut=terbaru|terlama
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../logika/helpers.php';

header('Content-Type: application/json; charset=utf-8');

$idPengguna = (int) ($_SESSION['id_pengguna'] ?? 0);
if ($idPengguna === 0) {
    http_response_code(401);
    echo json_encode(['sukses' => false, 'pesan' => 'Belum login.']);
    exit;
}

$db      = sh_db();
$tanggal = trim($_GET['tanggal'] ?? '') ?: null;
$urut    = ($_GET['urut'] ?? '') === 'terlama' ? 'terlama' : 'terbaru';

try {
    $data  = sh_ambil_riwayat($db, $idPengguna, $tanggal, $urut);
    $total = count(sh_ambil_riwayat($db, $idPengguna, null, 'terbaru'));
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['sukses' => false, 'pesan' => 'Riwayat gagal dimuat.']);
    exit;
}

echo json_encode(['sukses' => true, 'total' => $total, 'data' => $data], JSON_UNESCAPED_UNICODE);
