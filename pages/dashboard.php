<?php
require_once __DIR__ . '/../includes/auth_check.php';

$namaPengguna = $_SESSION['nama_lengkap'] ?? 'Mahasiswa';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sehatify</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<div class="app-layout">

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <div style="display: none;">
        Tes sidebar
    </div>

    <main class="main-content">
        <?php include __DIR__ . '/../includes/topbar.php'; ?>

        <div class="dashboard">
            <section class="welcome">
                <h1>Halo, <?= htmlspecialchars($namaPengguna) ?>! 👋</h1>
                <p>Selamat datang di Sehatify. Yuk, mulai penilaian pola hidup sehat Anda!</p>
            </section>

            <section class="hero">
                <div class="hero-content">
                    <h2>
                        Sehat Itu Awal dari
                        <span>Kualitas Hidup</span>
                        yang Lebih Baik!
                    </h2>
                    <p>
                        Kenali kebiasaan pola hidup sehatmu bersama Sehatify
                        dan dapatkan rekomendasi yang sesuai.
                    </p>
                    <a href="data_diri.php" class="btn-start">
                        Mulai Penilaian <span>→</span>
                    </a>
                </div>

                <div class="hero-picture">
                    <img src="../assets/img/Logo sehatify.png" alt="Ilustrasi Sehatify">
                </div>
            </section>

            <section class="aspect-grid">
                <article class="aspect-card">
                    <div class="aspect-icon">☾</div>
                    <h3>Pola Tidur</h3>
                    <p>Evaluasi kebiasaan istirahat Anda.</p>
                </article>

                <article class="aspect-card">
                    <div class="aspect-icon">♟</div>
                    <h3>Aktivitas Fisik</h3>
                    <p>Kenali aktivitas fisik sehari-hari.</p>
                </article>

                <article class="aspect-card">
                    <div class="aspect-icon">♨</div>
                    <h3>Pola Makan</h3>
                    <p>Evaluasi kebiasaan konsumsi makanan.</p>
                </article>

                <article class="aspect-card">
                    <div class="aspect-icon">♧</div>
                    <h3>Kebiasaan Minum</h3>
                    <p>Perhatikan kecukupan cairan tubuh.</p>
                </article>
            </section>

            <section class="daily-tip">
                <div class="tip-icon">♧</div>
                <div class="tip-text">
                    <h4>Tips Sehat Pekan Ini</h4>
                    <p>
                        Minum satu gelas air putih bersuhu ruang tepat setelah
                        bangun tidur untuk menyegarkan tubuh.
                    </p>
                </div>
                <span class="tip-tag">#SehatKampus</span>
            </section>

            <footer class="footer">
                ♧ PEMBERITAHUAN KESEHATAN
            </footer>
        </div>
    </main>
</div>
</body>
</html>
