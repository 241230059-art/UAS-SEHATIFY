<?php
/* Memastikan pengguna sudah login; bila belum, arahkan ke halaman login. */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/helpers.php';

if (empty($_SESSION['id_pengguna'])) {
    pindah('login', 'Silakan login terlebih dahulu.');
}
