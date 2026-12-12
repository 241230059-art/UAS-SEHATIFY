<?php
// TEMPLATE UTAMA KUESIONER SEHATIFY

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../config/koneksi.php";

// Jenis kuesioner dari file pemanggil
$jenis = $jenis ?? ($_GET['jenis'] ?? '');

// Pengaturan setiap kuesioner
$daftar = [
    'tidur' => [
        'nama' => 'Pola Tidur',
        'step' => 2,
        'sebelumnya' => 'data_diri.php',
        'selanjutnya' => 'kuesioner_aktivitas.php'
    ],
    'aktivitas' => [
        'nama' => 'Aktivitas Fisik',
        'step' => 3,
        'sebelumnya' => 'kuesioner_tidur.php',
        'selanjutnya' => 'kuesioner_makan.php'
    ],
    'makan' => [
        'nama' => 'Pola Makan',
        'step' => 4,
        'sebelumnya' => 'kuesioner_aktivitas.php',
        'selanjutnya' => 'kuesioner_minum.php'
    ],
    'minum' => [
        'nama' => 'Kebiasaan Minum',
        'step' => 5,
        'sebelumnya' => 'kuesioner_makan.php',
        'selanjutnya' => null
    ]
];

// Validasi jenis kuesioner
if (!isset($daftar[$jenis])) {
    exit("Jenis kuesioner tidak ditemukan.");
}

$config = $daftar[$jenis];

$nama_aspek = $config['nama'];
$step = $config['step'];
$kembali = $config['sebelumnya'];
$selanjutnya = $config['selanjutnya'];

$isTerakhir = ($jenis === 'minum');

// Data pengguna dari session
$nama_pengguna = $_SESSION['nama'] ?? 'Pengguna';
$email_pengguna = $_SESSION['email'] ?? '';

$inisial = strtoupper(
    substr($nama_pengguna, 0, 1)
);

// Nama seluruh tahapan
$tahapan = [
    'Data Diri',
    'Pola Tidur',
    'Aktivitas Fisik',
    'Pola Makan',
    'Kebiasaan Minum'
];

// Mengambil pertanyaan dari database
$sql = "SELECT
            p.id_pertanyaan,
            p.kode_pertanyaan,
            p.teks_pertanyaan,
            pl.id_pilihan,
            pl.teks_pilihan
        FROM aspek_penilaian a
        JOIN indikator i
            ON a.id_aspek = i.id_aspek
        JOIN pertanyaan p
            ON i.id_indikator = p.id_indikator
        JOIN pilihan_jawaban pl
            ON p.id_pertanyaan = pl.id_pertanyaan
        WHERE a.nama_aspek = ?
        ORDER BY p.urutan, pl.id_pilihan";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    exit("Query database gagal: " .
        htmlspecialchars(mysqli_error($conn)));
}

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
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
    <?= htmlspecialchars($nama_aspek) ?> - Sehatify
</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
rel="stylesheet">

<style>

:root {
    --primary: #16834A;
    --secondary: #DDF3E3;
    --white: #FFFFFF;
    --background: #EDFFEF;
    --text-primary: #252525;
    --text-secondary: #6B7280;
    --border: #E5E7EB;

    --font-family: 'Poppins', sans-serif;

    --radius-card: 20px;
    --radius-button: 30px;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: var(--font-family);
    background: var(--background);
    color: var(--text-primary);
}

/* SIDEBAR */

.sidebar {
    width: 195px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: white;
    padding: 25px 15px;
    display: flex;
    flex-direction: column;
    z-index: 10;
}

.logo {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 40px;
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
    gap: 10px;
}

.menu a {
    text-decoration: none;
    color: #666;
    font-size: 12px;
    padding: 11px;
    border-radius: 9px;
    transition: .2s;
}

.menu a:hover {
    color: var(--primary);
    background: var(--secondary);
}

.logout {
    margin-top: auto;
    padding-top: 18px;
    border-top: 1px solid #eee;
}

.logout a {
    text-decoration: none;
    font-size: 12px;
    color: #666;
}

/* TOPBAR */

.topbar {
    height: 65px;
    position: fixed;
    top: 0;
    right: 0;
    left: 195px;
    background: white;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    padding: 0 35px;
    z-index: 5;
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

/* MAIN */

.main {
    margin-left: 195px;
    padding: 95px 35px 45px;
    min-height: 100vh;
}

.container {
    max-width: 1000px;
    margin: auto;
}

/* STEPPER */

.stepper {
    display: flex;
    background: white;
    border-radius: 20px;
    padding: 30px 15px;
    margin-bottom: 28px;
}

.step {
    flex: 1;
    position: relative;
    text-align: center;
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

.step.completed::before,
.step.active::before {
    background: var(--primary);
}

.circle {
    width: 32px;
    height: 32px;
    margin: 0 auto 8px;
    border-radius: 50%;
    background: #E8F0E9;
    color: #849487;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 1;
    font-size: 12px;
    font-weight: 700;
}

.completed .circle {
    background: #A6E9BA;
    color: var(--primary);
}

.active .circle {
    background: var(--primary);
    color: white;
}

.step strong {
    display: block;
    font-size: 10px;
}

.step small {
    font-size: 9px;
    color: var(--text-secondary);
}

.active small {
    color: var(--primary);
    font-weight: 700;
}

/* HEADING */

.heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 28px;
}

.label-step {
    color: var(--primary);
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 10px;
}

h1 {
    font-size: 25px;
    margin-bottom: 8px;
}

.subtitle {
    color: var(--text-secondary);
    font-size: 12px;
}

.privacy {
    background: var(--secondary);
    color: var(--primary);
    border-radius: 30px;
    padding: 9px 14px;
    font-size: 10px;
    white-space: nowrap;
}

/* PROGRESS */

.progress-card {
    background: white;
    border-radius: 13px;
    padding: 16px;
    margin-bottom: 20px;
}

.progress-info {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    font-size: 10px;
    color: var(--primary);
    font-weight: 600;
    margin-bottom: 10px;
}

.progress-bg {
    height: 8px;
    background: #E5F0E8;
    border-radius: 20px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    width: 0;
    background: var(--primary);
    transition: .3s;
}

/* QUESTION CARD */

.question-card {
    background: white;
    border-radius: var(--radius-card);
    padding: 25px;
    margin-bottom: 18px;
    box-shadow: 0 3px 12px rgba(0,0,0,.025);
}

.question-code {
    display: inline-block;
    color: var(--primary);
    background: #E5F5EA;
    border-radius: 20px;
    padding: 5px 10px;
    font-size: 9px;
    font-weight: 700;
    margin-bottom: 12px;
}

.question-card h3 {
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 16px;
}

/* OPTIONS */

.options {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.option {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border-radius: 8px;
    background: white;
    font-size: 11px;
    cursor: pointer;
    transition: .2s;
}

.option:hover {
    background: #F0FAF3;
}

.option:has(input:checked) {
    background: #E3F5EA;
    color: var(--primary);
    font-weight: 600;
}

.option input {
    appearance: none;
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    border: 1.5px solid #C9D9CD;
    border-radius: 50%;
    cursor: pointer;
}

.option input:checked {
    border: 5px solid var(--primary);
}

/* INFO */

.info-complete {
    background: #E3F5E9;
    color: var(--primary);
    padding: 17px;
    border-radius: 12px;
    font-size: 11px;
    line-height: 1.7;
    margin: 25px 0;
}

/* NAVIGATION */

.navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.btn {
    border: none;
    text-decoration: none;
    border-radius: var(--radius-button);
    padding: 13px 22px;
    font-family: var(--font-family);
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s;
}

.btn-back {
    background: #E2F3E7;
    color: var(--primary);
}

.btn-next {
    background: var(--primary);
    color: white;
}

.btn-next:hover {
    background: #106A3B;
}

.btn-next:disabled {
    opacity: .5;
    cursor: not-allowed;
}

/* RESPONSIVE */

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
        text-align: center;
        font-size: 17px;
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

    .heading {
        display: block;
    }

    .privacy {
        display: inline-block;
        margin-top: 12px;
    }

    h1 {
        font-size: 20px;
    }

    .question-card {
        padding: 18px;
    }

    .question-card h3 {
        font-size: 12px;
    }

    .navigation {
        flex-wrap: wrap;
    }

    .btn {
        padding: 12px 15px;
    }
}

</style>
</head>

<body>

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="logo">

        <div class="logo-icon">☘</div>

        <div class="logo-text">
            <h2>Sehatify</h2>
            <small>Portal Kesehatan Kampus</small>
        </div>

    </div>

    <nav class="menu">

        <a href="../index.php">
            ▦ <span class="menu-text">Dashboard</span>
        </a>

        <a href="../pages/riwayat.php">
            ▤ <span class="menu-text">Riwayat Penilaian</span>
        </a>

        <a href="data_diri.php">
            ◉ <span class="menu-text">Profil</span>
        </a>

    </nav>

    <div class="logout">
        <a href="../logout.php">
            ↪ <span class="logout-text">Keluar</span>
        </a>
    </div>

</aside>

<!-- TOPBAR -->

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

<!-- MAIN -->

<main class="main">

<div class="container">

    <!-- STEPPER -->

    <section class="stepper">

        <?php foreach ($tahapan as $index => $nama): ?>

            <?php
                $nomor = $index + 1;

                $class = '';

                if ($nomor < $step) {
                    $class = 'completed';
                } elseif ($nomor === $step) {
                    $class = 'active';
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
                    <?php
                    if ($nomor < $step) {
                        echo 'Selesai';
                    } elseif ($nomor === $step) {
                        echo $jumlah . ' Pertanyaan';
                    }
                    ?>
                </small>

            </div>

        <?php endforeach; ?>

    </section>

    <!-- HEADING -->

    <div class="heading">

        <div>

            <div class="label-step">
                ● Langkah <?= $step ?> dari 5
                • Kuesioner <?= htmlspecialchars($nama_aspek) ?>
            </div>

            <h1>
                Kuesioner <?= htmlspecialchars($nama_aspek) ?>
            </h1>

            <p class="subtitle">
                Jawablah pertanyaan berikut berdasarkan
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

    <!-- FORM -->

    <form action="../proses/simpan_kuesioner.php"
          method="POST"
          id="formKuesioner">

        <input type="hidden"
               name="jenis"
               value="<?= htmlspecialchars($jenis) ?>">

        <?php if ($jumlah === 0): ?>

            <div class="question-card">

                <h3>
                    Belum ada pertanyaan untuk
                    <?= htmlspecialchars($nama_aspek) ?>.
                </h3>

                <p>
                    Silakan periksa data pertanyaan pada database.
                </p>

            </div>

        <?php else: ?>

            <?php $nomor = 1; ?>

            <?php foreach ($pertanyaan as $id => $item): ?>

                <section class="question-card">

                    <div class="question-code">
                        <?= htmlspecialchars($item['kode']) ?>
                        &nbsp; <?= strtoupper(htmlspecialchars($nama_aspek)) ?>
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

        <!-- INFO -->

        <div class="info-complete" id="infoComplete">

            ◉ Jawab seluruh pertanyaan untuk melanjutkan
            penilaian pola hidup sehat.

        </div>

        <!-- NAVIGATION -->

        <div class="navigation">

            <a href="<?= htmlspecialchars($kembali) ?>"
               class="btn btn-back">

                ← Kembali

            </a>

            <button type="submit"
                    class="btn btn-next"
                    id="btnNext"
                    <?= $jumlah === 0 ? 'disabled' : '' ?>>

                <?php if ($isTerakhir): ?>

                    Lihat Hasil Penilaian →

                <?php else: ?>

                    Selanjutnya
                    (<?= htmlspecialchars($daftar[
                        array_search($selanjutnya, array_column($daftar, 'selanjutnya'))
                    ]['nama'] ?? '') ?>) →

                <?php endif; ?>

            </button>

        </div>

    </form>

</div>

</main>

<!-- JAVASCRIPT -->

<script>

const form = document.getElementById('formKuesioner');

const progressText = document.getElementById('progressText');

const progressFill = document.getElementById('progressFill');

const infoComplete = document.getElementById('infoComplete');

const btnNext = document.getElementById('btnNext');

const total = <?= (int)$jumlah ?>;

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

        infoComplete.innerHTML =
            '✓ <strong>Semua ' + total +
            ' pertanyaan telah dijawab lengkap.</strong><br>' +
            'Jawaban kamu sudah lengkap. Klik tombol selanjutnya untuk melanjutkan.';

        btnNext.disabled = false;

    } else {

        infoComplete.textContent =
            '◉ Jawab seluruh pertanyaan untuk melanjutkan penilaian pola hidup sehat.';

        btnNext.disabled = true;

    }

}

form.addEventListener('change', updateProgress);

form.addEventListener('submit', function(event) {

    const answered = form.querySelectorAll(
        'input[type="radio"]:checked'
    ).length;

    if (answered !== total || total === 0) {

        event.preventDefault();

        alert('Silakan jawab semua pertanyaan terlebih dahulu.');

    }

});

updateProgress();

</script>

</body>
</html>