<?php
/* Helper umum Sehatify (dipakai semua anggota). */

/** @param mixed $s */
function e($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function token()
{
    return $_SESSION['token'] ??= bin2hex(random_bytes(16));
}

function cek_token()
{
    if (
        $_SERVER['REQUEST_METHOD'] !== 'POST' ||
        !hash_equals(token(), (string) ($_POST['token'] ?? ''))
    ) {
        exit('Permintaan tidak valid.');
    }
}

/**
 * Alamat dasar proyek di browser, mis. "/UAS%20Sehatify".
 * Dipakai agar redirect selalu benar, baik dipanggil dari index.php
 * maupun dari berkas di folder proses/.
 */
function url_dasar(): string
{
    static $dasar = null;
    if ($dasar !== null) {
        return $dasar;
    }

    $akar = str_replace('\\', '/', dirname(__DIR__));
    $doc  = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $doc  = $doc ? str_replace('\\', '/', $doc) : '';

    if ($doc !== '' && stripos($akar, $doc) === 0) {
        $rel = trim(substr($akar, strlen($doc)), '/');
    } else {
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $rel = trim(preg_replace('#/(proses|pages|includes)$#', '', $dir), '/');
    }

    $dasar = $rel === '' ? '' : '/' . implode('/', array_map('rawurlencode', explode('/', $rel)));
    return $dasar;
}

/** Pindah halaman (opsional dengan pesan satu kali tampil). */
function pindah(string $halaman, string $pesan = '')
{
    if ($pesan) {
        $_SESSION['pesan'] = $pesan;
    }

    header('Location: ' . url_dasar() . '/index.php?page=' . urlencode($halaman));
    exit;
}

function pesan()
{
    if (!empty($_SESSION['pesan'])) {
        echo '<p class="pesan" role="alert">' . e($_SESSION['pesan']) . '</p>';
        unset($_SESSION['pesan']);
    }
}
