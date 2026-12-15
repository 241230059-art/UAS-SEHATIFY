
<?php
session_start();

/* =====================================
   1. KONEKSI DATABASE
===================================== */

$koneksi = new mysqli("localhost", "root", "", "db_uas_sehatify");

if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8mb4");


/* =====================================
   2. DATA PENGGUNA
===================================== */

$idPengguna = $_SESSION['id_pengguna'] ?? null;
$namaPengguna = $_SESSION['nama_lengkap'] ?? 'Mahasiswa';
$inisial = strtoupper(substr($namaPengguna, 0, 1));

$hasilAspek = [];
$rekomendasi = [];
$tanggalPenilaian = null;
$idPenilaian = null;
$pesanUtama = "Yuk, terus jaga kebiasaan hidup sehatmu!";


/* =====================================
   3. AMBIL PENILAIAN TERBARU
===================================== */

if ($idPengguna) {

    $queryPenilaian = "
        SELECT id_penilaian, tanggal_penilaian
        FROM Penilaian
        WHERE id_pengguna = ?
        ORDER BY tanggal_penilaian DESC
        LIMIT 1
    ";

    $stmtPenilaian = $koneksi->prepare($queryPenilaian);
    $stmtPenilaian->bind_param("i", $idPengguna);
    $stmtPenilaian->execute();

    $resultPenilaian = $stmtPenilaian->get_result();

    if ($rowPenilaian = $resultPenilaian->fetch_assoc()) {
        $idPenilaian = $rowPenilaian['id_penilaian'];
        $tanggalPenilaian = $rowPenilaian['tanggal_penilaian'];
    }

    $stmtPenilaian->close();
}


/* =====================================
   4. AMBIL HASIL EMPAT ASPEK
===================================== */

if ($idPenilaian) {

    $queryHasil = "
        SELECT
            ha.id_hasil_aspek,
            ha.id_aspek,
            ha.total_skor,
            ha.kategori_akhir,
            ha.nilai_mb,
            ha.nilai_md,
            ha.nilai_cf,
            ap.nama_aspek
        FROM Hasil_Aspek ha
        INNER JOIN Aspek_Penilaian ap
            ON ha.id_aspek = ap.id_aspek
        WHERE ha.id_penilaian = ?
        ORDER BY ha.id_aspek ASC
    ";

    $stmtHasil = $koneksi->prepare($queryHasil);
    $stmtHasil->bind_param("i", $idPenilaian);
    $stmtHasil->execute();

    $resultHasil = $stmtHasil->get_result();

    while ($row = $resultHasil->fetch_assoc()) {
        $hasilAspek[] = $row;
    }

    $stmtHasil->close();


    /* =====================================
       5. AMBIL REKOMENDASI
    ===================================== */

    $queryRekomendasi = "
        SELECT
            r.id_rekomendasi,
            r.id_aspek,
            r.kategori,
            r.teks_rekomendasi,
            ap.nama_aspek,
            ha.kategori_akhir
        FROM Hasil_Aspek ha
        INNER JOIN Aspek_Penilaian ap
            ON ha.id_aspek = ap.id_aspek
        INNER JOIN Rekomendasi r
            ON r.id_aspek = ha.id_aspek
            AND LOWER(r.kategori) = LOWER(ha.kategori_akhir)
        WHERE ha.id_penilaian = ?
        ORDER BY ha.id_aspek ASC
    ";

    $stmtRekomendasi = $koneksi->prepare($queryRekomendasi);
    $stmtRekomendasi->bind_param("i", $idPenilaian);
    $stmtRekomendasi->execute();

    $resultRekomendasi = $stmtRekomendasi->get_result();

    while ($row = $resultRekomendasi->fetch_assoc()) {
        $rekomendasi[] = $row;
    }

    $stmtRekomendasi->close();


    /* =====================================
       6. PESAN UTAMA BERDASARKAN KATEGORI
    ===================================== */

    $jumlahBaik = 0;
    $jumlahCukup = 0;
    $jumlahKurang = 0;

    foreach ($hasilAspek as $hasil) {
        $kategori = strtolower($hasil['kategori_akhir']);

        if ($kategori === 'baik') {
            $jumlahBaik++;
        } elseif ($kategori === 'cukup') {
            $jumlahCukup++;
        } elseif ($kategori === 'kurang') {
            $jumlahKurang++;
        }
    }

    if ($jumlahKurang > 0) {
        $pesanUtama = "Yuk, tingkatkan lagi kebiasaan hidup sehatmu!";
    } elseif ($jumlahCukup > 0) {
        $pesanUtama = "Kebiasaanmu sudah cukup baik, yuk terus tingkatkan!";
    } elseif ($jumlahBaik === 4) {
        $pesanUtama = "Hidup sehatmu sudah bagus, pertahankan ya!";
    }
}


/* =====================================
   7. FUNGSI TAMPILAN
===================================== */

function formatKategori($kategori) {
    return ucfirst(strtolower($kategori));
}

function formatPersen($nilai) {
    return number_format((float)$nilai, 2, ',', '.') . '%';
}

function classKategori($kategori) {
    $kategori = strtolower($kategori);

    if ($kategori === 'baik') {
        return 'baik';
    } elseif ($kategori === 'cukup') {
        return 'cukup';
    }

    return 'kurang';
}

function ikonAspek($nama) {
    $ikon = [
        'Pola Tidur' => '☾',
        'Aktivitas Fisik' => '♟',
        'Pola Makan' => '♨',
        'Kebiasaan Minum' => '♧'
    ];

    return $ikon[$nama] ?? '●';
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hasil Penilaian | Sehatify</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>

        :root {
            --green: #16834A;
            --green-dark: #116B3C;
            --green-light: #DDF3E3;
            --background: #F3F5F3;
            --white: #FFFFFF;
            --text: #252525;
            --muted: #6B7280;
            --border: #E5E7EB;

            --baik: #16834A;
            --cukup: #EAB308;
            --kurang: #DC2626;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--background);
            color: var(--text);
            font-size: 13px;
        }

        /* LAYOUT */

        .app-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* SIDEBAR */

        .sidebar {
            width: 260px;
            min-width: 260px;
            min-height: 100vh;
            background: white;
            border-right: 1px solid var(--border);
            padding: 20px 14px 16px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 0 5px;
            margin-bottom: 34px;
        }

        .brand img {
            width: 38px;
            height: 38px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand-name {
            color: var(--green);
            font-size: 17px;
            font-weight: 700;
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 9px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 9px;
            text-decoration: none;
            color: #454545;
            font-size: 12px;
            font-weight: 500;
        }

        .menu-link:hover {
            background: #EDF8F0;
            color: var(--green);
        }

        .menu-link.active {
            background: var(--green);
            color: white;
        }

        .menu-symbol {
            width: 17px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding-top: 12px;
        }

        /* MAIN */

        .main-content {
            flex: 1;
            min-width: 0;
        }

        /* TOPBAR */

        .topbar {
            height: 72px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 30px;
        }

        .user-area {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            background: var(--green);
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 600;
        }

        .user-name {
            font-size: 11px;
            font-weight: 600;
        }

        .user-role {
            font-size: 9px;
            color: var(--muted);
        }

        /* CONTENT */

        .content {
            max-width: 1500px;
            margin: auto;
            padding: 25px 30px 24px;
        }

        /* PESAN UTAMA */

        .result-banner {
            background: linear-gradient(110deg, #DDF6E6, #BFF0D1);
            border-radius: 18px;
            min-height: 68px;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .result-banner h2 {
            font-size: 16px;
            color: #244D35;
            font-weight: 600;
        }

        /* JUDUL */

        .section-heading {
            margin-bottom: 13px;
        }

        .section-heading h1 {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 10px;
        }

        /* KARTU HASIL */

        .result-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 22px;
        }

        .result-card {
            background: white;
            border: 1px solid #EDF0ED;
            border-radius: 15px;
            padding: 15px;
            min-width: 0;
        }

        .result-card-header {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 10px;
        }

        .result-icon {
            width: 33px;
            height: 33px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #E4F6E9;
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .result-title {
            flex: 1;
            min-width: 0;
        }

        .result-title h3 {
            font-size: 11px;
            font-weight: 600;
        }

        .result-title span {
            color: var(--muted);
            font-size: 9px;
        }

        /* BADGE */

        .status {
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 8px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status.baik {
            background: #DDF3E3;
            color: var(--baik);
        }

        .status.cukup {
            background: #FEF3C7;
            color: #A16207;
        }

        .status.kurang {
            background: #FEE2E2;
            color: var(--kurang);
        }

        .result-description {
            color: var(--muted);
            font-size: 9px;
            line-height: 1.7;
            margin-bottom: 11px;
        }

        .result-bottom {
            border-top: 1px solid #F0F0F0;
            padding-top: 9px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .cf-label {
            color: var(--muted);
            font-size: 9px;
        }

        .cf-value {
            color: var(--green);
            font-size: 12px;
            font-weight: 700;
        }

        /* REKOMENDASI */

        .recommendation-section {
            margin-bottom: 17px;
        }

        .recommendation-heading {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 4px;
        }

        .recommendation-heading h2 {
            font-size: 15px;
            font-weight: 700;
        }

        .recommendation-heading span {
            color: var(--green);
            font-size: 17px;
        }

        .recommendation-subtitle {
            color: var(--muted);
            font-size: 9px;
            margin-bottom: 12px;
        }

        .recommendation-box {
            background: white;
            border: 1px solid #EDF0ED;
            border-radius: 16px;
            padding: 12px;
        }

        .recommendation-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px;
            border-bottom: 1px solid #F0F0F0;
        }

        .recommendation-item:last-child {
            border-bottom: none;
        }

        .recommendation-icon {
            width: 28px;
            height: 28px;
            flex-shrink: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .recommendation-icon.baik {
            background: #DDF3E3;
            color: var(--baik);
        }

        .recommendation-icon.cukup {
            background: #FEF3C7;
            color: #A16207;
        }

        .recommendation-icon.kurang {
            background: #FEE2E2;
            color: var(--kurang);
        }

        .recommendation-text {
            flex: 1;
        }

        .recommendation-text h4 {
            font-size: 10px;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .recommendation-text p {
            color: var(--muted);
            font-size: 9px;
            line-height: 1.7;
        }

        /* KETERANGAN CF */

        .cf-information {
            background: #EAF5ED;
            border-radius: 13px;
            padding: 12px 15px;
            display: flex;
            gap: 10px;
            margin-bottom: 17px;
        }

        .cf-information-icon {
            color: var(--green);
            font-size: 16px;
        }

        .cf-information h4 {
            font-size: 9px;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .cf-information p {
            color: var(--muted);
            font-size: 8px;
            line-height: 1.7;
        }

        /* TOMBOL */

        .action-buttons {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .btn {
            border: none;
            border-radius: 25px;
            padding: 10px 17px;
            font-family: inherit;
            font-size: 9px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-dashboard {
            color: var(--green);
            background: #DDF3E3;
        }

        .btn-pdf {
            color: white;
            background: var(--green);
        }

        .btn:hover {
            opacity: 0.85;
        }

        /* KONDISI KOSONG */

        .empty-state {
            background: white;
            border-radius: 15px;
            padding: 35px 20px;
            text-align: center;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 15px;
            margin-bottom: 6px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 10px;
            margin-bottom: 15px;
        }

        /* RESPONSIVE */

        @media (max-width: 800px) {
            .sidebar {
                width: 210px;
                min-width: 210px;
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            .app-layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
                min-height: auto;
            }

            .sidebar-menu {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .sidebar-bottom {
                margin-top: 12px;
            }

            .content {
                padding: 18px 14px;
            }

            .result-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
                align-items: stretch;
            }

            .action-buttons .btn {
                justify-content: center;
            }
        }

        /* CETAK / SIMPAN PDF */

        @media print {
            body {
                background: white;
            }

            .sidebar,
            .topbar,
            .action-buttons {
                display: none !important;
            }

            .app-layout {
                display: block;
            }

            .content {
                max-width: 100%;
                padding: 15px;
            }

            .result-card,
            .recommendation-box,
            .cf-information {
                break-inside: avoid;
            }
        }

    </style>
</head>

<body>

<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <img src="../assets/img/Logo sehatify.png" alt="Logo Sehatify">

            <div>
                <div class="brand-name">Sehatify</div>
                <div class="brand-subtitle">Portal Kesehatan Kampus</div>
            </div>
        </div>

        <nav class="sidebar-menu">

            <a href="dashboard.php" class="menu-link">
                <span class="menu-symbol">▦</span>
                <span>Dashboard</span>
            </a>

            <a href="riwayat.php" class="menu-link">
                <span class="menu-symbol">◷</span>
                <span>Riwayat Penilaian</span>
            </a>

            <a href="profil.php" class="menu-link">
                <span class="menu-symbol">♙</span>
                <span>Profil</span>
            </a>

        </nav>

        <div class="sidebar-bottom">
            <a href="../proses/logout.php" class="menu-link">
                <span class="menu-symbol">⇥</span>
                <span>Keluar</span>
            </a>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="user-area">

                <div class="avatar">
                    <?= htmlspecialchars($inisial) ?>
                </div>

                <div>
                    <div class="user-name">
                        <?= htmlspecialchars($namaPengguna) ?>
                    </div>

                    <div class="user-role">
                        Pengguna Sehatify
                    </div>
                </div>

            </div>

        </header>


        <div class="content">

            <!-- PESAN UTAMA -->
            <section class="result-banner">
                <h2>
                    <?= htmlspecialchars($pesanUtama) ?>
                </h2>
            </section>


            <?php if (empty($hasilAspek)): ?>

                <section class="empty-state">
                    <h3>Belum Ada Hasil Penilaian</h3>

                    <p>
                        Selesaikan seluruh tahapan kuesioner terlebih dahulu
                        untuk melihat hasil penilaian dan rekomendasimu.
                    </p>

                    <a href="dashboard.php" class="btn btn-dashboard">
                        ← Kembali ke Dashboard
                    </a>
                </section>

            <?php else: ?>

                <!-- JUDUL HASIL -->
                <section class="section-heading">

                    <h1>▣ Hasil Penilaianmu</h1>

                    <p>
                        Ringkasan hasil penilaian berdasarkan metode
                        Forward Chaining dan Certainty Factor (CF).
                    </p>

                </section>


                <!-- EMPAT KARTU HASIL -->
                <section class="result-grid">

                    <?php foreach ($hasilAspek as $hasil): ?>

                        <?php
                            $kategori = $hasil['kategori_akhir'];
                            $class = classKategori($kategori);

                            $namaAspek = $hasil['nama_aspek'];

                            $deskripsi = [
                                'Pola Tidur' => 'Hasil evaluasi kebiasaan istirahat dan tidurmu.',
                                'Aktivitas Fisik' => 'Hasil evaluasi aktivitas fisik sehari-harimu.',
                                'Pola Makan' => 'Hasil evaluasi kebiasaan konsumsi makananmu.',
                                'Kebiasaan Minum' => 'Hasil evaluasi kebiasaan memenuhi kebutuhan cairan tubuh.'
                            ];

                            $deskripsiAspek = $deskripsi[$namaAspek] ?? 'Hasil evaluasi aspek penilaianmu.';
                        ?>

                        <article class="result-card">

                            <div class="result-card-header">

                                <div class="result-icon">
                                    <?= ikonAspek($namaAspek) ?>
                                </div>

                                <div class="result-title">

                                    <h3>
                                        <?= htmlspecialchars($namaAspek) ?>
                                    </h3>

                                    <span>
                                        Total skor: <?= (int)$hasil['total_skor'] ?>
                                    </span>

                                </div>

                                <span class="status <?= $class ?>">
                                    <?= htmlspecialchars(formatKategori($kategori)) ?>
                                </span>

                            </div>

                            <p class="result-description">
                                <?= htmlspecialchars($deskripsiAspek) ?>
                            </p>

                            <div class="result-bottom">

                                <span class="cf-label">
                                    ◉ Certainty Factor (CF)
                                </span>

                                <span class="cf-value">
                                    <?= formatPersen((float)$hasil['nilai_cf'] * 100) ?>
                                </span>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </section>


                <!-- REKOMENDASI -->
                <section class="recommendation-section">

                    <div class="recommendation-heading">
                        <span>✿</span>
                        <h2>Rekomendasi Buat Kamu</h2>
                    </div>

                    <p class="recommendation-subtitle">
                        Langkah kecil yang bisa kamu lakukan untuk menjaga
                        dan meningkatkan kebiasaan hidup sehat.
                    </p>

                    <div class="recommendation-box">

                        <?php if (empty($rekomendasi)): ?>

                            <div class="recommendation-item">
                                <div class="recommendation-text">
                                    <h4>Rekomendasi belum tersedia</h4>
                                    <p>
                                        Data rekomendasi untuk kategori hasil
                                        penilaian ini belum dimasukkan ke database.
                                    </p>
                                </div>
                            </div>

                        <?php else: ?>

                            <?php foreach ($rekomendasi as $item): ?>

                                <?php
                                    $class = classKategori($item['kategori_akhir']);
                                ?>

                                <div class="recommendation-item">

                                    <div class="recommendation-icon <?= $class ?>">
                                        <?= ikonAspek($item['nama_aspek']) ?>
                                    </div>

                                    <div class="recommendation-text">

                                        <h4>
                                            <?= htmlspecialchars($item['nama_aspek']) ?>

                                            <span class="status <?= $class ?>">
                                                <?= htmlspecialchars(formatKategori($item['kategori_akhir'])) ?>
                                            </span>
                                        </h4>

                                        <p>
                                            <?= htmlspecialchars($item['teks_rekomendasi']) ?>
                                        </p>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </div>

                </section>


                <!-- PENJELASAN CF -->
                <section class="cf-information">

                    <div class="cf-information-icon">ⓘ</div>

                    <div>

                        <h4>
                            Tingkat Keyakinan Sistem (Certainty Factor)
                        </h4>

                        <p>
                            Nilai CF menunjukkan tingkat keyakinan sistem
                            terhadap kategori hasil penilaian. Semakin tinggi
                            nilai CF, semakin tinggi tingkat keyakinan sistem
                            terhadap hasil tersebut.
                        </p>

                    </div>

                </section>


                <!-- TOMBOL AKSI -->
                <div class="action-buttons">

                    <a href="dashboard.php" class="btn btn-dashboard">
                        ← Kembali ke Dashboard
                    </a>

                    <button
                        type="button"
                        class="btn btn-pdf"
                        onclick="window.print()"
                    >
                        ↓ Unduh Hasil Penilaian (PDF)
                    </button>

                </div>

            <?php endif; ?>

        </div>

    </main>

</div>

</body>
</html>

<?php
$koneksi->close();
?>
