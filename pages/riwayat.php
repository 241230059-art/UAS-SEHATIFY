<?php
/*
 * Riwayat Penilaian - index.php?page=riwayat
 * Filter: ?tanggal=YYYY-MM-DD&urut=terbaru|terlama (juga dipakai riwayat.js lewat proses/ambil_riwayat.php)
 */
if (basename($_SERVER['SCRIPT_NAME']) !== 'index.php') {
    header('Location: ../index.php?page=riwayat');
    exit;
}

require_once __DIR__ . '/../logika/helpers.php';

$db = sh_db();
$idPengguna = (int) ($_SESSION['id_pengguna'] ?? 0);

$tanggal = trim($_GET['tanggal'] ?? '');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    $tanggal = '';
}
$urut = ($_GET['urut'] ?? '') === 'terlama' ? 'terlama' : 'terbaru';

$galat = null;
$semua = $data = [];
try {
    $semua = sh_ambil_riwayat($db, $idPengguna, null, 'terbaru');
    $data  = ($tanggal === '' && $urut === 'terbaru') ? $semua : sh_ambil_riwayat($db, $idPengguna, $tanggal ?: null, $urut);
} catch (Throwable $ex) {
    $galat = 'Riwayat belum bisa dimuat.';
}

$kolom = ['tidur', 'aktivitas', 'makan', 'minum'];
?>
<link rel="stylesheet" href="assets/css/riwayat.css">

<div class="riwayat" id="halamanRiwayat" data-endpoint="proses/ambil_riwayat.php" data-detail="proses/detail_riwayat.php">
    <header class="judul">
        <div>
            <h1>Riwayat Penilaian</h1>
            <p>Lihat kembali hasil penilaian pola hidup sehatmu.</p>
        </div>
        <a class="btn utama" href="index.php?page=data_diri">+ Mulai Penilaian Baru</a>
    </header>

    <section class="ringkas">
        <span class="ringkas-ikon" aria-hidden="true">🗂</span>
        <div>
            <strong id="jumlahTotal"><?= count($semua) ?></strong>
            <span>penilaian tersimpan</span>
        </div>
    </section>

    <form class="filter" id="formFilter" method="get" action="index.php">
        <input type="hidden" name="page" value="riwayat">
        <label>Tanggal
            <input type="date" name="tanggal" id="filterTanggal" value="<?= e($tanggal) ?>">
        </label>
        <label>Urutkan
            <select name="urut" id="filterUrut">
                <option value="terbaru" <?= $urut === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                <option value="terlama" <?= $urut === 'terlama' ? 'selected' : '' ?>>Terlama</option>
            </select>
        </label>
        <button type="submit" class="btn garis kecil">Terapkan</button>
        <a class="btn teks kecil" href="index.php?page=riwayat" id="resetFilter">Reset</a>
    </form>

    <?php if ($galat): ?><p class="galat"><?= e($galat) ?></p><?php endif; ?>

    <div class="tabel-bungkus">
        <table class="tabel">
            <thead>
                <tr>
                    <th>No</th><th>Tanggal</th><th>Pola Tidur</th><th>Aktivitas Fisik</th>
                    <th>Pola Makan</th><th>Kebiasaan Minum</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody id="badanTabel">
            <?php if (!$data): ?>
                <tr class="baris-kosong"><td colspan="7">
                    <?= ($tanggal !== '') ? 'Tidak ada penilaian pada tanggal tersebut.' : 'Belum ada riwayat penilaian. Mulai penilaian pertamamu!' ?>
                </td></tr>
            <?php else: foreach ($data as $i => $r): ?>
                <tr>
                    <td data-label="No"><?= $i + 1 ?></td>
                    <td data-label="Tanggal"><?= e($r['tanggal']) ?></td>
                    <?php foreach ($kolom as $k): ?>
                        <td data-label="<?= ['tidur' => 'Pola Tidur', 'aktivitas' => 'Aktivitas Fisik', 'makan' => 'Pola Makan', 'minum' => 'Kebiasaan Minum'][$k] ?>">
                            <span class="badge <?= sh_kelas_kategori($r[$k]) ?>"><?= e($r[$k]) ?></span>
                        </td>
                    <?php endforeach; ?>
                    <td data-label="Aksi"><a class="detail" href="proses/detail_riwayat.php?id=<?= (int) $r['id'] ?>">Lihat Detail</a></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="assets/js/riwayat.js" defer></script>
