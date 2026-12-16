<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/koneksi.php';

// Dukungan jika file koneksi memakai $koneksi atau $conn
$db = $koneksi ?? $conn ?? null;
if (!$db) {
    die('Koneksi database tidak ditemukan.');
}

// Pastikan pengguna sudah login
if (!isset($_SESSION['id_pengguna'])) {
    header('Location: ../pages/login.php');
    exit;
}

// Pastikan formulir dikirim dengan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/data_diri.php');
    exit;
}

$id_pengguna   = (int) $_SESSION['id_pengguna'];
$nama          = trim($_POST['nama_lengkap'] ?? '');
$usia_raw      = $_POST['usia'] ?? '';
$usia          = filter_var($usia_raw, FILTER_VALIDATE_INT);
$jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');

// Simpan input lama jika validasi gagal
$_SESSION['old_data_diri'] = [
    'nama_lengkap'  => $nama,
    'usia'          => $usia_raw,
    'jenis_kelamin' => $jenis_kelamin,
];

if ($nama === '') {
    $_SESSION['error_data_diri'] = 'Nama lengkap wajib diisi.';
    header('Location: ../pages/data_diri.php');
    exit;
}

// Sesuaikan rentang usia jika perlu (di sini 18 - 25 tahun sesuai dua versi sebelumnya)
if ($usia === false || $usia < 18 || $usia > 25) {
    $_SESSION['error_data_diri'] = 'Usia harus berada antara 18 sampai 25 tahun.';
    header('Location: ../pages/data_diri.php');
    exit;
}

if (!in_array($jenis_kelamin, ['Laki-laki', 'Perempuan'], true)) {
    $_SESSION['error_data_diri'] = 'Silakan pilih jenis kelamin.';
    header('Location: ../pages/data_diri.php');
    exit;
}

$sql = "INSERT INTO penilaian
        (id_pengguna, nama_lengkap, usia, jenis_kelamin, tanggal_penilaian)
        VALUES (?, ?, ?, ?, NOW())";

$stmt = mysqli_prepare($db, $sql);
if (!$stmt) {
    $_SESSION['error_data_diri'] = 'Gagal menyiapkan penyimpanan data.';
    header('Location: ../pages/data_diri.php');
    exit;
}

mysqli_stmt_bind_param($stmt, 'isis', $id_pengguna, $nama, $usia, $jenis_kelamin);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['id_penilaian'] = mysqli_insert_id($db);
    $_SESSION['data_diri'] = [
        'nama_lengkap'  => $nama,
        'usia'          => $usia,
        'jenis_kelamin' => $jenis_kelamin,
    ];

    unset($_SESSION['old_data_diri'], $_SESSION['error_data_diri']);
    mysqli_stmt_close($stmt);

    // Arahkan langsung ke halaman kuesioner pola tidur
    header('Location: ../pages/kuesioner_tidur.php');
    exit;
}

$_SESSION['error_data_diri'] = 'Gagal menyimpan data diri. Silakan coba kembali.';
mysqli_stmt_close($stmt);
header('Location: ../pages/data_diri.php');
exit;