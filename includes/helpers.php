<?php

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function token() {
    return $_SESSION['token'] ??= bin2hex(random_bytes(16));
}

function cek_token() {
    if (
        $_SERVER['REQUEST_METHOD'] !== 'POST' ||
        !hash_equals(token(), (string)($_POST['token'] ?? ''))
    ) {
        exit('Permintaan tidak valid.');
    }
}

function pindah($halaman, $pesan = '') {
    if ($pesan) {
        $_SESSION['pesan'] = $pesan;
    }

    header("Location: index.php?page=" . urlencode($halaman));
    exit;
}

function pesan() {
    if (!empty($_SESSION['pesan'])) {
        echo '<p class="pesan" role="alert">'
            . e($_SESSION['pesan'])
            . '</p>';

        unset($_SESSION['pesan']);
    }
}

?>