<?php
// TEMPLATE UTAMA KUESIONER SEHATIFY
// Dimuat oleh index.php lewat file pemanggil
// (kuesioner_tidur.php, kuesioner_aktivitas.php, dst.).
// Sidebar dan topbar sudah disediakan oleh index.php.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi biasanya sudah dimuat index.php. Muat hanya jika belum ada.
if (!isset($conn)) {
    require_once __DIR__ . '/../config/koneksi.php';
}

// Jenis kuesioner dari file pemanggil
$jenis = $jenis ?? ($_GET['jenis'] ?? '');

// Pengaturan setiap kuesioner (nilai 'sebelumnya' dan 'selanjutnya'
// adalah nama halaman untuk index.php?page=...)
$daftar = [
    'tidur' => [
        'nama' => 'Pola Tidur',
        'step' => 2,
        'sebelumnya' => 'data_diri',
        'selanjutnya' => 'kuesioner_aktivitas',
        'nama_selanjutnya' => 'Aktivitas Fisik'
    ],
    'aktivitas' => [
        'nama' => 'Aktivitas Fisik',
        'step' => 3,
        'sebelumnya' => 'kuesioner_tidur',
        'selanjutnya' => 'kuesioner_makan',
        'nama_selanjutnya' => 'Pola Makan'
    ],
    'makan' => [
        'nama' => 'Pola Makan',
        'step' => 4,
        'sebelumnya' => 'kuesioner_aktivitas',
        'selanjutnya' => 'kuesioner_minum',
        'nama_selanjutnya' => 'Kebiasaan Minum'
    ],
    'minum' => [
        'nama' => 'Kebiasaan Minum',
        'step' => 5,
        'sebelumnya' => 'kuesioner_makan',
        'selanjutnya' => null,
        'nama_selanjutnya' => ''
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
$nama_selanjutnya = $config['nama_selanjutnya'];

$isTerakhir = ($jenis === 'minum');

// Kuesioner yang pilihannya ditampilkan 2 kolom
$dua_kolom = in_array($jenis, ['tidur', 'aktivitas']);

// Kuesioner yang pertanyaannya diberi nomor
$pakai_nomor = in_array($jenis, ['makan', 'minum']);

// Nama seluruh tahapan
$tahapan = [
    'Data Diri',
    'Pola Tidur',
    'Aktivitas Fisik',
    'Pola Makan',
    'Kebiasaan Minum'
];

// Jumlah pertanyaan tiap aspek (untuk teks di bawah stepper)
$jumlah_per_aspek = [];

$sql_hitung = "SELECT a.nama_aspek,
                      COUNT(DISTINCT p.id_pertanyaan) AS total
               FROM aspek_penilaian a
               JOIN indikator i ON a.id_aspek = i.id_aspek
               JOIN pertanyaan p ON i.id_indikator = p.id_indikator
               GROUP BY a.nama_aspek";

$hasil_hitung = mysqli_query($conn, $sql_hitung);

if ($hasil_hitung) {
    while ($baris = mysqli_fetch_assoc($hasil_hitung)) {
        $jumlah_per_aspek[$baris['nama_aspek']] = (int)$baris['total'];
    }
}

// Mengambil pertanyaan dari database
$sql = "SELECT
            p.id_pertanyaan,
            p.kode_pertanyaan,
            p.teks_pertanyaan,
            i.*,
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

        // Label kategori (nama indikator) kalau ada di tabel indikator
        $tag = $row['nama_indikator']
            ?? $row['indikator']
            ?? $row['nama']
            ?? '';

        $pertanyaan[$id] = [
            'kode' => $row['kode_pertanyaan'],
            'teks' => $row['teks_pertanyaan'],
            'tag' => (string)$tag,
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

<link rel="stylesheet" href="assets/css/penilaian.css">

<div class="pn-wrap">

    <!-- STEPPER -->

    <section class="stepper">

        <?php foreach ($tahapan as $index => $label_tahap): ?>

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
                    <?= $nomor ?>. <?= htmlspecialchars($label_tahap) ?>
                </strong>

                <small>
                    <?php
                    if ($nomor < $step) {
                        echo 'Selesai';
                    } elseif ($nomor === $step) {
                        echo $jumlah . ' Pertanyaan';
                    } elseif (isset($jumlah_per_aspek[$label_tahap])) {
                        echo $jumlah_per_aspek[$label_tahap] . ' Pertanyaan';
                    }
                    ?>
                </small>

            </div>

        <?php endforeach; ?>

    </section>

    <!-- HEADING + PROGRESS -->

    <section class="heading-card">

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

        <div class="progress-info">

            <span>◉ Progres Pengisian</span>

            <span id="progressText">
                0 dari <?= $jumlah ?> Pertanyaan Terjawab (0%)
            </span>

        </div>

        <div class="progress-bg">

            <div class="progress-fill" id="progressFill"></div>

        </div>

    </section>

    <!-- FORM -->

    <form action="proses/simpan_kuesioner.php"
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

            <?php $no = 1; ?>

            <?php foreach ($pertanyaan as $id => $item): ?>

                <section class="question-card">

                    <div class="question-head">

                        <span class="question-code">
                            <?= htmlspecialchars($item['kode']) ?>
                        </span>

                        <?php if ($item['tag'] !== ''): ?>
                            <span class="question-tag">
                                <?= htmlspecialchars($item['tag']) ?>
                            </span>
                        <?php endif; ?>

                    </div>

                    <h3>
                        <?= $pakai_nomor ? $no . '. ' : '' ?><?= htmlspecialchars($item['teks']) ?>
                    </h3>

                    <div class="options <?= $dua_kolom ? 'options-2col' : '' ?>">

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

                <?php $no++; ?>

            <?php endforeach; ?>

        <?php endif; ?>

        <!-- INFO -->

        <div class="info-complete" id="infoComplete">

            <span class="info-icon">◉</span>

            <div>
                Jawab seluruh pertanyaan untuk melanjutkan
                penilaian pola hidup sehat.
            </div>

        </div>

        <!-- NAVIGASI -->

        <div class="navigation">

            <a href="index.php?page=<?= htmlspecialchars($kembali) ?>"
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
                    (<?= htmlspecialchars($nama_selanjutnya) ?>) →

                <?php endif; ?>

            </button>

        </div>

    </form>

</div>

<script>

(function () {

    const form = document.getElementById('formKuesioner');
    const progressText = document.getElementById('progressText');
    const progressFill = document.getElementById('progressFill');
    const infoComplete = document.getElementById('infoComplete');
    const btnNext = document.getElementById('btnNext');

    const total = <?= (int)$jumlah ?>;
    const namaSelanjutnya = <?= json_encode($isTerakhir ? 'penilaian' : $nama_selanjutnya) ?>;

    function updateProgress() {

        const answered = form.querySelectorAll(
            'input[type="radio"]:checked'
        ).length;

        const percentage = total > 0
            ? Math.round((answered / total) * 100)
            : 0;

        const lengkap = (answered === total && total > 0);

        progressText.textContent = lengkap
            ? answered + ' dari ' + total +
              ' Pertanyaan Terjawab (' + percentage + '%) · Lengkap'
            : answered + ' dari ' + total +
              ' Pertanyaan Terjawab (' + percentage + '%)';

        progressFill.style.width = percentage + '%';

        if (lengkap) {

            infoComplete.innerHTML =
                '<span class="info-icon">✓</span>' +
                '<div><strong>Semua ' + total +
                ' pertanyaan telah dijawab lengkap.</strong> ' +
                (<?= $isTerakhir ? 'true' : 'false' ?>
                    ? 'Klik &lsquo;Lihat Hasil Penilaian&rsquo; untuk memproses evaluasi gaya hidup sehat Anda.'
                    : 'Klik &lsquo;Selanjutnya&rsquo; untuk melanjutkan ke kuesioner ' + namaSelanjutnya + '.') +
                '</div>';

            btnNext.disabled = false;

        } else {

            infoComplete.innerHTML =
                '<span class="info-icon">◉</span>' +
                '<div>Jawab seluruh pertanyaan untuk melanjutkan ' +
                'penilaian pola hidup sehat.</div>';

            btnNext.disabled = true;

        }

    }

    form.addEventListener('change', updateProgress);

    form.addEventListener('submit', function (event) {

        const answered = form.querySelectorAll(
            'input[type="radio"]:checked'
        ).length;

        if (answered !== total || total === 0) {

            event.preventDefault();

            alert('Silakan jawab semua pertanyaan terlebih dahulu.');

        }

    });

    updateProgress();

})();

</script>