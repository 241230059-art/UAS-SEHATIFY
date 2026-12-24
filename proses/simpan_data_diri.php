<?php

// Mulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memanggil koneksi database
require_once __DIR__ . '/../config/koneksi.php';

// Pastikan koneksi tersedia
$db = $conn ?? $koneksi ?? null;

if (!$db) {
    die('Koneksi database tidak ditemukan.');
}

// Pastikan pengguna sudah login
if (!isset($_SESSION['id_pengguna'])) {
    header('Location: ../index.php?page=login');
    exit;
}

// Pastikan formulir dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?page=data_diri');
    exit;
}

// Ambil ID pengguna
$id_pengguna = (int) $_SESSION['id_pengguna'];

// Ambil data dari formulir
$nama = trim($_POST['nama_lengkap'] ?? '');
$usia_raw = $_POST['usia'] ?? '';
$usia = filter_var($usia_raw, FILTER_VALIDATE_INT);
$jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');

// Simpan input lama jika validasi gagal
$_SESSION['old_data_diri'] = [
    'nama_lengkap' => $nama,
    'usia' => $usia_raw,
    'jenis_kelamin' => $jenis_kelamin
];

// Validasi nama
if ($nama === '') {
    $_SESSION['error_data_diri'] = 'Nama lengkap wajib diisi.';
    header('Location: ../index.php?page=data_diri');
    exit;
}

// Validasi usia
if ($usia === false || $usia < 18 || $usia > 25) {
    $_SESSION['error_data_diri'] =
        'Usia harus berada antara 18 sampai 25 tahun.';
    header('Location: ../index.php?page=data_diri');
    exit;
}

// Validasi jenis kelamin
if (!in_array($jenis_kelamin, ['Laki-laki', 'Perempuan'], true)) {
    $_SESSION['error_data_diri'] = 'Silakan pilih jenis kelamin.';
    header('Location: ../index.php?page=data_diri');
    exit;
}

// Query menyimpan data diri
$sql = "INSERT INTO penilaian
        (id_pengguna, nama_lengkap, usia, jenis_kelamin, tanggal_penilaian)
        VALUES (?, ?, ?, ?, NOW())";

$stmt = mysqli_prepare($db, $sql);

if (!$stmt) {
    $_SESSION['error_data_diri'] =
        'Gagal menyiapkan penyimpanan data.';
    header('Location: ../index.php?page=data_diri');
    exit;
}

// Mengikat parameter
mysqli_stmt_bind_param(
    $stmt,
    'isis',
    $id_pengguna,
    $nama,
    $usia,
    $jenis_kelamin
);

// Menyimpan data
if (mysqli_stmt_execute($stmt)) {

    // Simpan ID penilaian
    $_SESSION['id_penilaian'] = mysqli_insert_id($db);

    // Simpan data diri ke session
    $_SESSION['data_diri'] = [
        'nama_lengkap' => $nama,
        'usia' => $usia,
        'jenis_kelamin' => $jenis_kelamin
    ];

    // Hapus pesan dan input sementara
    unset(
        $_SESSION['old_data_diri'],
        $_SESSION['error_data_diri']
    );

    mysqli_stmt_close($stmt);

    // Lanjut ke kuesioner pola tidur
    header('Location: ../index.php?page=kuesioner_tidur');
    exit;

} else {

    $_SESSION['error_data_diri'] =
        'Gagal menyimpan data diri. Silakan coba kembali.';

    mysqli_stmt_close($stmt);

    header('Location: ../index.php?page=data_diri');
    exit;
}