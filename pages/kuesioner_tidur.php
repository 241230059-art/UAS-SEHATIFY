<?php
$jenis = 'tidur';
require __DIR__ . '/template_kuesioner.php';

session_start();
require_once "../config/koneksi.php";

// Pastikan formulir dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/data_diri.php");
    exit;
}

// Ambil data dari formulir
$nama = trim($_POST["nama_lengkap"] ?? "");
$usia = (int) ($_POST["usia"] ?? 0);
$jenis_kelamin = trim($_POST["jenis_kelamin"] ?? "");

// Validasi data
if ($nama === "" || $usia <= 0 || $usia > 120 || $jenis_kelamin === "") {
    echo "<script>
        alert('Data diri belum lengkap atau tidak valid!');
        window.location='../pages/data_diri.php';
    </script>";
    exit;
}

if (!in_array($jenis_kelamin, ["Laki-laki", "Perempuan"], true)) {
    echo "<script>
        alert('Pilihan jenis kelamin tidak valid!');
        window.location='../pages/data_diri.php';
    </script>";
    exit;
}

// Ambil ID pengguna dari session login
$id_pengguna = $_SESSION["id_pengguna"] ?? null;

if (!$id_pengguna) {
    die("Session pengguna tidak ditemukan. Silakan login terlebih dahulu.");
}

// Sesuaikan nama koneksi jika di koneksi.php menggunakan $conn
$db = $koneksi ?? $conn ?? null;

if (!$db) {
    die("Koneksi database tidak ditemukan.");
}

// Simpan data diri sebagai sesi penilaian baru
$sql = "INSERT INTO penilaian
        (id_pengguna, nama_lengkap, usia, jenis_kelamin, tanggal_penilaian)
        VALUES (?, ?, ?, ?, NOW())";

$stmt = mysqli_prepare($db, $sql);

if (!$stmt) {
    die("Gagal menyiapkan query: " . mysqli_error($db));
}

mysqli_stmt_bind_param(
    $stmt,
    "isis",
    $id_pengguna,
    $nama,
    $usia,
    $jenis_kelamin
);

if (mysqli_stmt_execute($stmt)) {

    // Simpan ID sesi penilaian untuk digunakan kuesioner
    $_SESSION["id_penilaian"] = mysqli_insert_id($db);

    header("Location: ../pages/kuesioner_tidur.php");
    exit;

} else {
    echo "Gagal menyimpan data diri: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
?>