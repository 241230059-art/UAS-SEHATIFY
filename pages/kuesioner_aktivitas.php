<?php
session_start();
require_once "../config/koneksi.php";

// Mengambil pertanyaan Aktivitas Fisik dari database
$jenis = "aktivitas";
$nama_aspek = "Aktivitas Fisik";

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

$nama_pengguna = $_SESSION['nama'] ?? 'Andi Saputra';
$email_pengguna = $_SESSION['email'] ?? 'andi.saputra@student.ac.id';

$inisial = strtoupper(substr($nama_pengguna, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Kuesioner Aktivitas Fisik - AI Sehatify</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

/* =========================
   VARIABEL WARNA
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
    top: 0;
    left: 0;
    width: 195px;
    height: 100vh;
    background: white;
    padding: 25px 15px;
    display: flex;
    flex-direction: column;
    z-index: 10;
    border-right: 1px solid #eee;
}

.logo {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 40px;
}

.logo-icon {
    font-size: 27px;
    color: var(--primary);
}

.logo h2 {
    color: var(--primary);
    font-size: 18px;
    font-weight: 700;
}

.logo small {
    display: block;
    font-size: 9px;
    color: var(--text-secondary);
    font-weight: 400;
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
    font-weight: 500;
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
    border-top: 1px solid #eee;
    padding-top: 15px;
}

.logout a {
    text-decoration: none;
    color: #666;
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
    border-bottom: 1px solid #eee;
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
    justify-content: center;
    align-items: center;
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
   MAIN CONTENT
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
    box-shadow: 0 3px 12px rgba(0,0,0,.03);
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

.step.completed .circle,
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

.label-step {
    color: var(--primary);
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 8px;
}

.heading {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    align-items: center;
}

h1 {
    font-size: 26px;
    margin-bottom: 5px;
}

.subtitle {
    font-size: 12px;
    color: var(--text-secondary);
    margin-bottom: 20px;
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
   PROGRESS
========================= */

.progress-card {
    background: white;
    padding: 16px;
    border-radius: 13px;
    margin-bottom: 20px;
}

.progress-info {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: var(--primary);
    font-weight: 600;
    margin-bottom: 10px;
}

.progress-bg {
    background: #E5F0E8;
    height: 8px;
    border-radius: 20px;
    overflow: hidden;
}

.progress-fill {
    background: var(--primary);
    height: 100%;
    width: 0%;
    border-radius: 20px;
    transition: width .3s;
}

/* =========================
   QUESTION CARD
========================= */

.question-card {
    background: white;
    padding: 24px;
    border-radius: var(--radius-card);
    margin-bottom: 18px;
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
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 5px;
}

.question-description {
    font-size: 10px;
    color: var(--text-secondary);
    margin-bottom: 20px;
}

/* =========================
   ANSWER OPTIONS
========================= */

.options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px 15px;
}

.option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px;
    border-radius: 30px;
    font-size: 11px;
    cursor: pointer;
    transition: .2s;
}

.option:hover {
    background: #F0F8F2;
}

.option:has(input:checked) {
    background: #E4F5E9;
    color: var(--primary);
    font-weight: 600;
}

.option input {
    appearance: none;
    width: 15px;
    height: 15px;
    border: 2px solid #DCE8DE;
    border-radius: 50%;
    flex-shrink: 0;
    cursor: pointer;
}

.option input:checked {
    border: 4px solid var(--primary);
    background: white;
}

/* =========================
   FOOTER / BUTTON
========================= */

.info-complete {
    background: #E7F6EB;
    color: var(--primary);
    padding: 15px;
    border-radius: 12px;
    font-size: 11px;
    margin: 25px 0;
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

    .question-card {
        padding: 18px;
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
        font-size: 21px;
    }

    .heading {
        display: block;
    }

    .privacy {
        display: inline-block;
        margin-bottom: 15px;
    }

    .options {
        grid-template-columns: 1fr;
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
        <a href="#">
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
     MAIN
========================= -->

<main class="main">

<div class="container">

    <!-- STEPPER -->

    <section class="stepper">

        <div class="step completed">
            <div class="circle">✓</div>
            <strong>1. Data Diri</strong>
            <small>Selesai</small>
        </div>

        <div class="step completed">
            <div class="circle">✓</div>
            <strong>2. Pola Tidur</strong>
            <small>Selesai</small>
        </div>

        <div class="step active">
            <div class="circle">3</div>
            <strong>3. Aktivitas Fisik</strong>
            <small><?= $jumlah ?> Pertanyaan</small>
        </div>

        <div class="step">
            <div class="circle">4</div>
            <strong>4. Pola Makan</strong>
            <small>6 Pertanyaan</small>
        </div>

        <div class="step">
            <div class="circle">5</div>
            <strong>5. Kebiasaan Minum</strong>
            <small>3 Pertanyaan</small>
        </div>

    </section>

    <!-- HEADING -->

    <div class="heading">

        <div>
            <div class="label-step">
                ♟ Langkah 3 dari 5 • Kuesioner Aktivitas Fisik
            </div>

            <h1>Kuesioner Aktivitas Fisik</h1>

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
            <div class="progress-fill" id="progressFill"></div>
        </div>

    </section>

    <!-- FORM PERTANYAAN -->

    <form action="../proses/simpan_kuesioner.php"
          method="POST"
          id="formKuesioner">

        <input type="hidden" name="jenis" value="aktivitas">

        <?php if ($jumlah === 0): ?>

            <div class="question-card">
                <p>
                    Belum ada pertanyaan Aktivitas Fisik di database.
                    Silakan periksa data pertanyaan dan pilihan jawaban.
                </p>
            </div>

        <?php else: ?>

            <?php
            $nomor = 1;

            $deskripsi = [
                'Aktivitas aerobik atau latihan intensitas sedang hingga tinggi.',
                'Waktu aktivitas per sesi latihan atau gerak aktif utama.',
                'Waktu duduk statis kumulatif harian di luar jam tidur malam.',
                'Jenis peregangan aktif dan perpindahan langkah di sela aktivitas.'
            ];
            ?>

            <?php foreach ($pertanyaan as $id => $item): ?>

                <section class="question-card">

                    <div class="question-top">

                        <span class="question-code">
                            <?= htmlspecialchars($item['kode'] ?: 'AF0' . $nomor) ?>
                        </span>

                        <span class="question-category">
                            Kuesioner Aktivitas Fisik Mingguan
                        </span>

                    </div>

                    <h3>
                        <?= $nomor ?>.
                        <?= htmlspecialchars($item['teks']) ?>
                    </h3>

                    <p class="question-description">
                        <?= htmlspecialchars($deskripsi[$nomor - 1] ?? 'Pilih jawaban yang paling sesuai dengan kebiasaan kamu.') ?>
                    </p>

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

        <!-- INFO -->

        <div class="info-complete" id="infoComplete">

            ◉ &nbsp; Jawab seluruh pertanyaan untuk melanjutkan
            ke kuesioner Pola Makan.

        </div>

        <!-- NAVIGATION -->

        <div class="navigation">

            <a href="kuesioner_tidur.php" class="btn btn-back">
                ← Kembali
            </a>

            <button
                type="submit"
                class="btn btn-next"
                id="btnNext"
                <?= $jumlah === 0 ? 'disabled' : '' ?>
            >
                Selanjutnya [Pola Makan] →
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
const btnNext = document.getElementById('btnNext');

const total = <?= $jumlah ?>;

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
            ' pertanyaan telah dijawab lengkap. Klik Selanjutnya untuk melanjutkan ke kuesioner Pola Makan.';

    } else {

        infoComplete.textContent =
            '◉ Jawab seluruh pertanyaan untuk melanjutkan ke kuesioner Pola Makan.';

    }
}

form.addEventListener('change', updateProgress);

form.addEventListener('submit', function(event) {

    const answered = form.querySelectorAll(
        'input[type="radio"]:checked'
    ).length;

    if (answered !== total) {
        event.preventDefault();
        alert('Silakan jawab semua pertanyaan terlebih dahulu.');
    }

});

updateProgress();

</script>

</body>
</html>