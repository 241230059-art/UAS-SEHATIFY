<?php
session_start();

require_once '../config/koneksi.php';
require_once '../includes/helpers.php';
require_once '../includes/auth_check.php';

// Pastikan formulir dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    pindah('data_diri');
    exit;
}

// Ambil ID pengguna yang sedang login
$id_pengguna = $_SESSION['id_pengguna'];

// Ambil data dari formulir
$nama = trim($_POST['nama_lengkap'] ?? '');
$usia = (int) ($_POST['usia'] ?? 0);
$jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');

// Validasi data
if (
    $nama === '' ||
    $usia < 18 ||
    $usia > 25 ||
    !in_array($jenis_kelamin, ['Laki-laki', 'Perempuan'], true)
) {
    echo "<script>
        alert('Data diri belum lengkap atau tidak valid!');
        history.back();
    </script>";
    exit;
}

// Simpan data diri ke tabel penilaian
$sql = "INSERT INTO penilaian
        (id_pengguna, nama_lengkap, usia, jenis_kelamin, tanggal_penilaian)
        VALUES (?, ?, ?, ?, NOW())";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die('Gagal menyiapkan query: ' . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    'isis',
    $id_pengguna,
    $nama,
    $usia,
    $jenis_kelamin
);

// Jika berhasil disimpan
if (mysqli_stmt_execute($stmt)) {

    // Simpan ID penilaian untuk kuesioner berikutnya
    $_SESSION['id_penilaian'] = mysqli_insert_id($conn);

    // Pindah ke halaman kuesioner pola tidur
    pindah('kuesioner_tidur');
    exit;

} else {
    die('Gagal menyimpan data diri: ' . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
?>