<?php
// Halaman ini dimuat oleh index.php (index.php?page=data_diri).
// Session, koneksi database, dan pengecekan login sudah dijalankan
// di index.php, jadi tidak perlu dipanggil lagi di sini.

// Ambil pesan error
$error = $_SESSION['error_data_diri'] ?? '';

// Ambil input sebelumnya
$old = $_SESSION['old_data_diri'] ?? [];

$nama = $old['nama_lengkap'] ?? '';
$usia = $old['usia'] ?? '';
$jenis_kelamin = $old['jenis_kelamin'] ?? '';

// Hapus pesan setelah dibaca
unset(
    $_SESSION['error_data_diri'],
    $_SESSION['old_data_diri']
);

// Tahapan penilaian (Data Diri = langkah 1)
$step = 1;
$tahapan = [
    'Data Diri',
    'Pola Tidur',
    'Aktivitas Fisik',
    'Pola Makan',
    'Kebiasaan Minum'
];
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
                    <?= $nomor === $step ? 'Wajib diisi' : '' ?>
                </small>

            </div>

        <?php endforeach; ?>

    </section>

    <!-- HEADING -->

    <div class="heading">

        <div>

            <div class="label-step">
                ● Langkah 1 dari 5 • Pengisian Profil Mahasiswa
            </div>

            <h1>Data Diri</h1>

            <p class="subtitle">
                Lengkapi data diri Anda untuk melanjutkan
                penilaian pola hidup sehat terpersonalisasi.
            </p>

        </div>

    </div>

    <!-- FORM -->

    <form action="proses/simpan_data_diri.php"
          method="POST"
          class="form-card"
          id="formDataDiri">

        <div class="form-head">

            <div>
                <h2 class="form-title">Lengkapi Data Diri</h2>
                <p class="form-desc">
                    Pastikan informasi yang Anda masukkan
                    sudah benar dan valid.
                </p>
            </div>

            <div class="badge-required">
                Wajib Diisi<br>
                (<span id="jumlahTerisi">0</span>/3)
            </div>

        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <div class="form-group">

            <label class="form-label" for="nama_lengkap">
                Nama Lengkap <span class="req">*</span>
            </label>

            <div class="input-wrap">

                <span class="input-icon">☺</span>

                <input
                    type="text"
                    id="nama_lengkap"
                    name="nama_lengkap"
                    value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="Masukkan nama lengkap"
                    required
                >

                <span class="input-check">✓</span>

            </div>

        </div>

        <div class="form-row">

            <div class="form-group">

                <label class="form-label" for="usia">
                    Usia <span class="req">*</span>
                </label>

                <div class="input-wrap">

                    <span class="input-icon">▦</span>

                    <input
                        type="number"
                        id="usia"
                        name="usia"
                        min="18"
                        max="25"
                        value="<?= htmlspecialchars((string)$usia, ENT_QUOTES, 'UTF-8'); ?>"
                        placeholder="Masukkan usia"
                        required
                    >

                    <span class="input-suffix">Tahun</span>

                </div>

            </div>

            <div class="form-group">

                <span class="form-label">
                    Jenis Kelamin <span class="req">*</span>
                </span>

                <div class="gender-toggle">

                    <label>
                        <input
                            type="radio"
                            name="jenis_kelamin"
                            value="Laki-laki"
                            <?= $jenis_kelamin === 'Laki-laki' ? 'checked' : ''; ?>
                            required
                        >
                        <span>♂ Laki-laki</span>
                    </label>

                    <label>
                        <input
                            type="radio"
                            name="jenis_kelamin"
                            value="Perempuan"
                            <?= $jenis_kelamin === 'Perempuan' ? 'checked' : ''; ?>
                        >
                        <span>♀ Perempuan</span>
                    </label>

                </div>

            </div>

        </div>

        <div class="form-submit">

            <button type="submit" class="btn btn-next btn-block">
                Simpan Data &amp; Lanjut Kuesioner →
            </button>

            <p class="form-note">
                Pastikan semua data telah diisi sebelum
                melanjutkan ke kuesioner Pola Tidur.
            </p>

        </div>

    </form>

</div>

<script>

(function () {

    const form = document.getElementById('formDataDiri');
    const namaInput = document.getElementById('nama_lengkap');
    const usiaInput = document.getElementById('usia');
    const jumlahTerisi = document.getElementById('jumlahTerisi');

    function cekIsian() {

        let terisi = 0;

        // Nama
        const namaOk = namaInput.value.trim() !== '';
        namaInput.closest('.input-wrap').classList.toggle('valid', namaOk);
        if (namaOk) terisi++;

        // Usia (18 - 25)
        const usia = parseInt(usiaInput.value, 10);
        if (usia >= 18 && usia <= 25) terisi++;

        // Jenis kelamin
        if (form.querySelector('input[name="jenis_kelamin"]:checked')) {
            terisi++;
        }

        jumlahTerisi.textContent = terisi;
    }

    form.addEventListener('input', cekIsian);
    form.addEventListener('change', cekIsian);

    cekIsian();

})();

</script>