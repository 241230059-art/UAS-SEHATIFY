<?php
/*
 * Koneksi database Sehatify.
 * Variabel $conn dipakai seluruh proyek ($koneksi adalah alias untuk berkas lama).
 * Catatan: tidak lagi memakai variabel $user/$host global supaya tidak menimpa
 * variabel $user (data pengguna login) yang dipakai topbar dan halaman profil.
 */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect('localhost', 'root', '', 'ai sehatify');
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $ex) {
    die('Koneksi database gagal: ' . htmlspecialchars($ex->getMessage(), ENT_QUOTES, 'UTF-8')
        . '<br>Pastikan MySQL di XAMPP menyala dan database ai_sehatify sudah di-import.');
}

$koneksi = $conn;