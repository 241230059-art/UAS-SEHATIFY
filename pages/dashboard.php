<?php
/*
 * Dashboard - dibuka lewat router: index.php?page=dashboard
 * Bila file ini dibuka langsung, pengguna diarahkan ke router.
 */
if (basename($_SERVER['SCRIPT_NAME']) !== 'index.php') {
    header('Location: ../index.php?page=dashboard');
    exit;
}

require_once __DIR__ . '/../logika/helpers.php';

// Nama untuk sapaan: dari $user (bila disediakan router), session, atau database
$namaPengguna = $user['nama'] ?? $_SESSION['nama_lengkap'] ?? null;
if (!$namaPengguna) {
    $db = sh_db();
    $stmt = mysqli_prepare($db, 'SELECT nama FROM pengguna WHERE id_pengguna = ?');
    $idp = (int) ($_SESSION['id_pengguna'] ?? 0);
    mysqli_stmt_bind_param($stmt, 'i', $idp);
    mysqli_stmt_execute($stmt);
    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    $namaPengguna = $baris['nama'] ?? 'Teman Sehat';
}

$kartuAspek = [
    ['Pola Tidur',       sh_ikon_aspek('Pola Tidur'),       'Kualitas dan durasi tidur harian'],
    ['Aktivitas Fisik',  sh_ikon_aspek('Aktivitas Fisik'),  'Frekuensi dan durasi bergerak'],
    ['Pola Makan',       sh_ikon_aspek('Pola Makan'),       'Keteraturan dan keseimbangan makan'],
    ['Kebiasaan Minum',  sh_ikon_aspek('Kebiasaan Minum'),  'Konsumsi air putih setiap hari'],
];
?>
<link rel="stylesheet" href="assets/css/dashboard.css">

<div class="dashboard">
    <section class="welcome">
        <h1>Halo, <?= e($namaPengguna) ?>! 👋</h1>
        <p>Yuk, cek kebiasaan pola hidup sehatmu hari ini.</p>
    </section>

    <section class="hero">
        <div class="hero-content">
            <h2>Jaga <span>Pola Hidup Sehat</span><br>Dimulai dari Sekarang</h2>
            <p>Sehatify membantu mahasiswa mengevaluasi kebiasaan tidur, aktivitas fisik, pola makan, dan kebiasaan minum, lengkap dengan rekomendasi yang mudah dilakukan.</p>
            <a class="btn-start" href="index.php?page=data_diri">Mulai Penilaian <span>→</span></a>
        </div>
        <div class="hero-picture">
            <img src="assets/img/hero-sehat.png" alt="Empat aspek pola hidup sehat">
        </div>
    </section>

    <section class="aspect-grid" aria-label="Aspek yang dinilai">
        <?php foreach ($kartuAspek as [$judul, $ikon, $ket]): ?>
            <article class="aspect-card">
                <div class="aspect-icon" aria-hidden="true"><?= $ikon ?></div>
                <h3><?= e($judul) ?></h3>
                <p><?= e($ket) ?></p>
            </article>
        <?php endforeach; ?>
    </section>

    <section class="daily-tip">
        <div class="tip-icon" aria-hidden="true">💡</div>
        <div class="tip-text">
            <h4>Tips Kesehatan</h4>
            <p>Minum air putih secara berkala, tidur lebih teratur, dan sempatkan bergerak setiap hari.</p>
        </div>
        <span class="tip-tag">Tips Sehat</span>
    </section>

    <p class="footer">Sehatify · Evaluasi pola hidup sehat mahasiswa</p>
</div>

<script src="assets/js/dashboard.js" defer></script>
