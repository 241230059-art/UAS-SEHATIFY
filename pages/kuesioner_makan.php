<?php
$jenis = 'makan';
require 'template_kuesioner.php';

session_start();
require_once "../config/koneksi.php";

// Session tetap digunakan untuk proses penyimpanan jawaban.
if (
    !isset($_SESSION['id_pengguna']) ||
    !isset($_SESSION['id_penilaian'])
) {
    header("Location: login.php");
    exit;
}

// Jenis kuesioner
$jenis = $_GET['jenis'] ?? '';

$daftar = [
    'tidur' => 'Pola Tidur',
    'aktivitas' => 'Aktivitas Fisik',
    'makan' => 'Pola Makan',
    'minum' => 'Kebiasaan Minum'
];

if (!isset($daftar[$jenis])) {
    exit("Jenis kuesioner tidak ditemukan.");
}

$nama_aspek = $daftar[$jenis];

// Urutan tahapan
$urutan = [
    'tidur' => 2,
    'aktivitas' => 3,
    'makan' => 4,
    'minum' => 5
];

$step = $urutan[$jenis];

// Navigasi kembali
$kembali = [
    'tidur' => 'data_diri.php',
    'aktivitas' => 'kuesioner_tidur.php',
    'makan' => 'kuesioner_aktivitas.php',
    'minum' => 'kuesioner_makan.php'
];

// Mengambil data pengguna
$nama_pengguna = $_SESSION['nama'] ?? 'Pengguna';
$email_pengguna = $_SESSION['email'] ?? '';

$inisial = strtoupper(substr($nama_pengguna, 0, 1));

// Mengambil pertanyaan dan pilihan jawaban dari MySQL
$sql = "SELECT
            p.id_pertanyaan,
            p.kode_pertanyaan,
            p.teks_pertanyaan,
            pl.id_pilihan,
            pl.teks_pilihan
        FROM aspek_penilaian a
        JOIN indikator i ON a.id_aspek = i.id_aspek
        JOIN pertanyaan p ON i.id_indikator = p.id_indikator
        JOIN pilihan_jawaban pl
            ON p.id_pertanyaan = pl.id_pertanyaan
        WHERE a.nama_aspek = ?
        ORDER BY p.urutan, pl.id_pilihan";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $nama_aspek);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$pertanyaan = [];

while ($row = mysqli_fetch_assoc($result)) {

    $id = $row['id_pertanyaan'];

    if (!isset($pertanyaan[$id])) {

        $pertanyaan[$id] = [
            'kode' => $row['kode_pertanyaan'],
            'teks' => $row['teks_pertanyaan'],
            'pilihan' => []
        ];
    }

    $pertanyaan[$id]['pilihan'][] = [
        'id' => $row['id_pilihan'],
        'teks' => $row['teks_pilihan']
    ];
}

mysqli_stmt_close($stmt);

$jumlah = count($pertanyaan);

$jumlah_tahap = [
    'tidur' => 5,
    'aktivitas' => 4,
    'makan' => 6,
    'minum' => 3
];

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
    <?= htmlspecialchars($nama_aspek) ?> - AI Sehatify
</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect"
      href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
      rel="stylesheet">

<style>

/* =========================
   ROOT / WARNA
========================= */

:root {
    --primary: #16834A;
    --secondary: #DDF3E3;
    --white: #FFFFFF;
    --background: #F3F5F3;
    --text-primary: #252525;
    --text-secondary: #6B7280;
    --border: #E5E7EB;

    --font-family: 'Poppins', sans-serif;

    --radius-card: 16px;
    --radius-button: 10px;
    --radius-input: 8px;

    --spacing-xs: 8px;
    --spacing-sm: 12px;
    --spacing-md: 16px;
    --spacing-lg: 24px;
    --spacing-xl: 32px;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: var(--font-family);
    background: #EDFFEF;
    color: var(--text-primary);
}

/* =========================
   SIDEBAR
========================= */

.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 195px;
    height: 100vh;
    background: white;
    padding: 22px 15px;
    display: flex;
    flex-direction: column;
    z-index: 10;
    border-right: 1px solid #eeeeee;
}

.logo {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 38px;
}

.logo-icon {
    color: var(--primary);
    font-size: 27px;
}

.logo h2 {
    color: var(--primary);
    font-size: 18px;
}

.logo small {
    font-size: 9px;
    color: var(--text-secondary);
}

.menu {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.menu a {
    text-decoration: none;
    color: #626262;
    padding: 11px 10px;
    border-radius: 9px;
    font-size: 12px;
    display: flex;
    gap: 10px;
    align-items: center;
}

.menu a:hover,
.menu a.active {
    background: var(--secondary);
    color: var(--primary);
}

.logout {
    margin-top: auto;
    border-top: 1px solid #eeeeee;
    padding-top: 15px;
}

.logout a {
    text-decoration: none;
    color: #666666;
    font-size: 12px;
}

/* =========================
   TOPBAR
========================= */

.topbar {
    position: fixed;
    top: 0;
    left: 195px;
    right: 0;
    height: 65px;
    background: white;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    padding: 0 35px;
    z-index: 5;
    border-bottom: 1px solid #eeeeee;
}

.user {
    display: flex;
    align-items: center;
    gap: 10px;
}

.avatar {
    width: 36px;
    height: 36px;
    background: var(--primary);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

.user-name {
    font-size: 12px;
    font-weight: 700;
}

.user-email {
    font-size: 10px;
    color: var(--text-secondary);
}

/* =========================
   MAIN
========================= */

.main {
    margin-left: 195px;
    padding: 95px 35px 40px;
    min-height: 100vh;
}

.container {
    max-width: 1000px;
    margin: auto;
}

/* =========================
   STEPPER
========================= */

.stepper {
    background: white;
    padding: 28px 15px;
    border-radius: 18px;
    display: flex;
    margin-bottom: 28px;
}

.step {
    flex: 1;
    text-align: center;
    position: relative;
}

.step:not(:first-child)::before {
    content: "";
    position: absolute;
    top: 15px;
    right: 50%;
    width: 100%;
    height: 2px;
    background: #DDE8DF;
}

.step.completed:not(:first-child)::before,
.step.active:not(:first-child)::before {
    background: var(--primary);
}

.circle {
    position: relative;
    z-index: 1;
    width: 30px;
    height: 30px;
    margin: auto auto 8px;
    border-radius: 50%;
    background: #E7EEE8;
    color: #7A8B7E;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 700;
}

.step.completed .circle {
    background: #A5E9BB;
    color: var(--primary);
}

.step.active .circle {
    background: var(--primary);
    color: white;
}

.step strong {
    font-size: 10px;
    display: block;
}

.step small {
    color: var(--text-secondary);
    font-size: 9px;
}

.step.active small {
    color: var(--primary);
    font-weight: 700;
}

/* =========================
   HEADING
========================= */

.heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.label-step {
    color: var(--primary);
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 8px;
}

h1 {
    font-size: 25px;
    margin-bottom: 5px;
}

.subtitle {
    font-size: 12px;
    color: var(--text-secondary);
}

.privacy {
    background: #E4F5E9;
    color: var(--primary);
    font-size: 10px;
    padding: 8px 12px;
    border-radius: 30px;
    white-space: nowrap;
}

/* =========================
   QUESTION CARD
========================= */

.question-card {
    background: white;
    padding: 23px;
    border-radius: var(--radius-card);
    margin-bottom: 16px;
    box-shadow: 0 3px 12px rgba(0,0,0,.025);
}

.question-top {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
}

.question-code {
    background: var(--primary);
    color: white;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
}

.question-category {
    background: var(--secondary);
    color: var(--primary);
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 9px;
}

.question-card h3 {
    font-size: 13px;
    line-height: 1.7;
    margin-bottom: 15px;
}

/* =========================
   PILIHAN JAWABAN
========================= */

.options {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px;
    border-radius: 30px;
    background: #F5FBF7;
    font-size: 11px;
    cursor: pointer;
    border: 1px solid transparent;
    transition: .2s;
}

.option:hover {
    background: #EAF7EE;
}

.option:has(input:checked) {
    background: #E2F6EA;
    border-color: #91CDA5;
    color: var(--primary);
    font-weight: 600;
}

.option input {
    appearance: none;
    width: 15px;
    height: 15px;
    border: 1.5px solid #C9D9CD;
    border-radius: 50%;
    flex-shrink: 0;
    cursor: pointer;
}

.option input:checked {
    border: 4px solid var(--primary);
    background: white;
}

/* =========================
   PROGRESS
========================= */

.progress-card {
    background: white;
    padding: 15px;
    border-radius: 13px;
    margin: 20px 0;
}

.progress-info {
    display: flex;
    justify-content: space-between;
    font-size: 10px;
    color: var(--primary);
    font-weight: 600;
    margin-bottom: 9px;
}

.progress-bg {
    height: 8px;
    background: #E5F0E8;
    border-radius: 20px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    width: 0%;
    background: var(--primary);
    transition: width .3s;
}

/* =========================
   INFO DAN NAVIGASI
========================= */

.info-complete {
    background: #E7F6EB;
    color: var(--primary);
    padding: 14px;
    border-radius: 12px;
    font-size: 10px;
    margin: 22px 0;
    line-height: 1.7;
}

.navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.btn {
    text-decoration: none;
    border: none;
    padding: 12px 22px;
    border-radius: 30px;
    font-family: var(--font-family);
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
}

.btn-back {
    background: #E4F5E9;
    color: var(--primary);
}

.btn-next {
    background: var(--primary);
    color: white;
}

.btn-next:hover {
    background: #106A3B;
}

button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width: 800px) {

    .sidebar {
        width: 65px;
        padding: 20px 8px;
    }

    .logo {
        justify-content: center;
    }

    .logo-text,
    .menu-text,
    .logout-text {
        display: none;
    }

    .menu a {
        justify-content: center;
        font-size: 18px;
    }

    .topbar {
        left: 65px;
        padding: 0 15px;
    }

    .main {
        margin-left: 65px;
        padding: 85px 15px 30px;
    }
}

@media(max-width: 550px) {

    .stepper {
        padding: 20px 5px;
    }

    .step strong {
        font-size: 8px;
    }

    .step small {
        font-size: 7px;
    }

    .circle {
        width: 25px;
        height: 25px;
    }

    h1 {
        font-size: 20px;
    }

    .heading {
        display: block;
    }

    .privacy {
        display: inline-block;
        margin-top: 12px;
    }

    .question-card {
        padding: 17px;
    }

    .question-card h3 {
        font-size: 12px;
    }

    .navigation {
        flex-wrap: wrap;
    }

    .btn {
        font-size: 10px;
        padding: 11px 15px;
    }
}

</style>

</head>

<body>

<!-- =========================
     SIDEBAR
========================= -->

<aside class="sidebar">

    <div class="logo">

        <div class="logo-icon">☘</div>

        <div class="logo-text">
            <h2>Sehatify</h2>
            <small>Pola Hidup Sehat</small>
        </div>

    </div>

    <nav class="menu">

        <a href="../index.php">
            <span>▦</span>
            <span class="menu-text">Dashboard</span>
        </a>

        <a href="#">
            <span>▤</span>
            <span class="menu-text">Riwayat Penilaian</span>
        </a>

        <a href="data_diri.php">
            <span>◉</span>
            <span class="menu-text">Profil</span>
        </a>

    </nav>

    <div class="logout">
        <a href="../pages/login.php">
            ↪ <span class="logout-text">Keluar</span>
        </a>
    </div>

</aside>

<!-- =========================
     TOPBAR
========================= -->

<header class="topbar">

    <div class="user">

        <div class="avatar">
            <?= htmlspecialchars($inisial) ?>
        </div>

        <div>

            <div class="user-name">
                <?= htmlspecialchars($nama_pengguna) ?>
            </div>

            <div class="user-email">
                <?= htmlspecialchars($email_pengguna) ?>
            </div>

        </div>

    </div>

</header>

<!-- =========================
     MAIN CONTENT
========================= -->

<main class="main">

<div class="container">

    <!-- STEPPER -->

    <section class="stepper">

        <?php
        $tahapan = [
            'Data Diri',
            'Pola Tidur',
            'Aktivitas Fisik',
            'Pola Makan',
            'Kebiasaan Minum'
        ];

        foreach ($tahapan as $index => $nama):
            $nomor = $index + 1;

            $class = '';

            if ($nomor < $step) {
                $class = 'completed';
            } elseif ($nomor === $step) {
                $class = 'active';
            }

            $keterangan = '';

            if ($nomor < $step) {
                $keterangan = 'Selesai';
            } else {
                $jenisTahap = [
                    1 => null,
                    2 => 'tidur',
                    3 => 'aktivitas',
                    4 => 'makan',
                    5 => 'minum'
                ];

                if ($nomor === 1) {
                    $keterangan = 'Profil';
                } else {
                    $keterangan = $jumlah_tahap[$jenisTahap[$nomor]]
                        . ' Pertanyaan';
                }
            }
        ?>

        <div class="step <?= $class ?>">

            <div class="circle">
                <?= $nomor < $step ? '✓' : $nomor ?>
            </div>

            <strong>
                <?= $nomor ?>. <?= htmlspecialchars($nama) ?>
            </strong>

            <small>
                <?= htmlspecialchars($keterangan) ?>
            </small>

        </div>

        <?php endforeach; ?>

    </section>

    <!-- JUDUL -->

    <div class="heading">

        <div>

            <div class="label-step">
                ♟ Langkah <?= $step - 1 ?> dari 5 •
                Kuesioner <?= htmlspecialchars($nama_aspek) ?>
            </div>

            <h1>
                Kuesioner <?= htmlspecialchars($nama_aspek) ?>
            </h1>

            <p class="subtitle">
                Jawab semua pertanyaan berikut berdasarkan
                kebiasaan kamu selama 7 hari terakhir.
            </p>

        </div>

        <div class="privacy">
            ♙ Kerahasiaan Jawaban Terjamin
        </div>

    </div>

    <!-- PROGRESS -->

    <section class="progress-card">

        <div class="progress-info">

            <span>◉ Progress Pengisian</span>

            <span id="progressText">
                0 dari <?= $jumlah ?> Pertanyaan Terjawab (0%)
            </span>

        </div>

        <div class="progress-bg">

            <div class="progress-fill"
                 id="progressFill">
            </div>

        </div>

    </section>

    <!-- PERTANYAAN -->

    <form action="../proses/simpan_kuesioner.php"
          method="POST"
          id="formKuesioner">

        <input type="hidden"
               name="jenis"
               value="<?= htmlspecialchars($jenis) ?>">

        <?php if ($jumlah === 0): ?>

            <section class="question-card">

                <h3>
                    Belum ada pertanyaan
                    <?= htmlspecialchars($nama_aspek) ?>
                    di database.
                </h3>

                <p>
                    Silakan periksa data pertanyaan dan pilihan
                    jawaban pada database.
                </p>

            </section>

        <?php else: ?>

            <?php $nomor = 1; ?>

            <?php foreach ($pertanyaan as $id => $item): ?>

                <section class="question-card">

                    <div class="question-top">

                        <span class="question-code">
                            <?= htmlspecialchars($item['kode'] ?: 'PM' . $nomor) ?>
                        </span>

                        <span class="question-category">
                            Kuesioner Pola Makan
                        </span>

                    </div>

                    <h3>
                        <?= $nomor ?>.
                        <?= htmlspecialchars($item['teks']) ?>
                    </h3>

                    <div class="options">

                        <?php foreach ($item['pilihan'] as $opsi): ?>

                            <label class="option">

                                <input
                                    type="radio"
                                    name="jawaban[<?= (int)$id ?>]"
                                    value="<?= (int)$opsi['id'] ?>"
                                    required
                                >

                                <span>
                                    <?= htmlspecialchars($opsi['teks']) ?>
                                </span>

                            </label>

                        <?php endforeach; ?>

                    </div>

                </section>

                <?php $nomor++; ?>

            <?php endforeach; ?>

        <?php endif; ?>

        <!-- INFORMASI -->

        <div class="info-complete" id="infoComplete">

            ◉ &nbsp; Jawab semua pertanyaan untuk melanjutkan
            ke kuesioner Kebiasaan Minum.

        </div>

        <!-- TOMBOL NAVIGASI -->

        <div class="navigation">

            <a href="<?= htmlspecialchars($kembali[$jenis]) ?>"
               class="btn btn-back">

                ← Kembali

            </a>

            <button
                type="submit"
                class="btn btn-next"
                id="btnNext"
                <?= $jumlah === 0 ? 'disabled' : '' ?>
            >

                <?= $jenis === 'minum'
                    ? 'Lihat Hasil Penilaian →'
                    : 'Selanjutnya [' .
                      ($jenis === 'makan' ? 'Kebiasaan Minum' :
                      ($jenis === 'aktivitas' ? 'Pola Makan' : 'Aktivitas Fisik'))
                      . '] →' ?>

            </button>

        </div>

    </form>

</div>

</main>

<!-- =========================
     JAVASCRIPT PROGRESS
========================= -->

<script>

const form = document.getElementById('formKuesioner');

const progressText = document.getElementById('progressText');

const progressFill = document.getElementById('progressFill');

const infoComplete = document.getElementById('infoComplete');

const total = <?= $jumlah ?>;

const jenis = <?= json_encode($jenis) ?>;

const tujuan = {
    tidur: 'Aktivitas Fisik',
    aktivitas: 'Pola Makan',
    makan: 'Kebiasaan Minum',
    minum: 'Hasil Penilaian'
};

function updateProgress() {

    const answered = form.querySelectorAll(
        'input[type="radio"]:checked'
    ).length;

    const percentage = total > 0
        ? Math.round((answered / total) * 100)
        : 0;

    progressText.textContent =
        answered + ' dari ' + total +
        ' Pertanyaan Terjawab (' + percentage + '%)';

    progressFill.style.width = percentage + '%';

    if (answered === total && total > 0) {

        infoComplete.textContent =
            '✓ Semua ' + total +
            ' pertanyaan telah dijawab lengkap. Klik Selanjutnya untuk m