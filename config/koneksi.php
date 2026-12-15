
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "db_uas_sehatify";

// Membuat koneksi ke database
$koneksi = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

// Memeriksa koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Mengatur karakter database
mysqli_set_charset($koneksi, "utf8mb4");

?>
