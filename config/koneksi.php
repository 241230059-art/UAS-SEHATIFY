<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $koneksi = new mysqli('localhost', 'root', '', 'sehatify'); // bawaan XAMPP
    $koneksi->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    exit('Koneksi database gagal. Pastikan MySQL aktif dan sehatify.sql sudah diimpor.');
}
