<?php
/*
 * Hasil Penilaian & Rekomendasi - index.php?page=hasil[&id=NOMOR]
 * Tanpa id: memakai penilaian yang baru selesai (session), lalu penilaian terakhir.
 */
if (basename($_SERVER['SCRIPT_NAME']) !== 'index.php') {
    $q = $_GET;
    $q['page'] = 'hasil';
    header('Location: ../index.php?' . http_build_query($q));
    exit;
}

require_once __DIR__ . '/../logika/helpers.php';

$db = sh_db();
$idPengguna = (int) ($_SESSION['id_pengguna'] ?? 0);
$idPenilaian = (int) ($_GET['id'] ?? $_SESSION['id_penilaian'] ?? 0);

$hasil = null;
$galat = null;

try {
    if ($idPenilaian === 0) {
        $idPenilaian = (int) sh_penilaian_terakhir($db, $idPengguna);
    }
    if ($idPenilaian > 0) {
        $hasil = sh_ambil_hasil($db, $idPenilaian, $idPengguna);
    }
} catch (Throwable $ex) {
    $galat = 'Hasil penilaian belum bisa ditampilkan. Pastikan semua kuesioner sudah terjawab.';
}
?>
<link rel="stylesheet" href="assets/css/hasil.css">

<div class="hasil">
<?php if (!$hasil): ?>
    <section class="kosong">
        <div class="kosong-ikon" aria-hidden="true">📋</div>
        <h1>Hasil Penilaian</h1>
        <p><?= e($galat ?? 'Belum ada hasil penilaian. Mulai penilaian pertamamu untuk melihat hasil dan rekomendasi.') ?></p>
        <a class="btn utama" href="index.php?page=data_diri">Mulai Penilaian</a>
    </section>
<?php else: ?>
    <header class="judul">
        <h1>Hasil Penilaian</h1>
        <p><?= e($hasil['penilaian']['nama_lengkap']) ?> · <?= e(sh_format_tanggal($hasil['penilaian']['tanggal_penilaian'])) ?></p>
    </header>

    <section class="pesan-utama">
        <span aria-hidden="true">🌿</span>
        <p><?= e($hasil['pesan']) ?></p>
    </section>

    <section class="grid-hasil" aria-label="Hasil per aspek">
        <?php foreach ($hasil['aspek'] as $nama => $a): $kelas = sh_kelas_kategori($a['kategori']); ?>
            <article class="kartu-hasil <?= $kelas ?>">
                <div class="kartu-atas">
                    <span class="ikon" aria-hidden="true"><?= sh_ikon_aspek($nama) ?></span>
                    <span class="badge <?= $kelas ?>"><?= e($a['kategori']) ?></span>
                </div>
                <h3><?= e($nama) ?></h3>
                <p class="deskripsi"><?= e($a['deskripsi']) ?></p>
                <p class="cf">Nilai CF <strong><?= e(sh_format_cf($a['cf'])) ?></strong></p>
            </article>
        <?php endforeach; ?>
    </section>

    <section class="blok">
        <h2>Rekomendasi untuk Kamu</h2>
        <div class="daftar-rekomendasi">
            <?php foreach ($hasil['aspek'] as $nama => $a): $kelas = sh_kelas_kategori($a['kategori']); ?>
                <div class="rekomendasi <?= $kelas ?>">
                    <h3><?= e($nama) ?></h3>
                    <p><?= e($a['rekomendasi']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="blok cf-info">
        <button type="button" class="cf-tombol" id="tombolCf" aria-expanded="false" aria-controls="isiCf">
            <span>Apa itu nilai CF?</span><span class="panah" aria-hidden="true">▾</span>
        </button>
        <div class="cf-isi" id="isiCf" hidden>
            <p>Nilai CF (Certainty Factor) menunjukkan seberapa yakin sistem terhadap kategori hasil pada tiap aspek. Nilai positif berarti jawabanmu lebih banyak mendukung kategori tersebut, nilai 0 berarti bukti terbagi rata, dan nilai negatif berarti jawabanmu lebih banyak bertentangan dengan kategori tersebut.</p>
            <p>CF bukan skor kesehatan dan bukan diagnosis. Kategori Baik, Cukup, atau Kurang tetap ditentukan dari total skor jawabanmu.</p>
        </div>
    </section>

    <p class="catatan">Rekomendasi bersifat umum dan bukan pengganti konsultasi tenaga kesehatan.</p>

    <div class="aksi">
        <div class="aksi">
        <a class="btn garis" href="index.php?page=riwayat">← Kembali ke Riwayat Penilaian</a>
        <a class="btn utama" href="proses/unduh_hasil.php?id=<?= (int) $hasil['penilaian']['id_penilaian'] ?>">⬇ Unduh Hasil (PDF)</a>
    </div>
    </div>
<?php endif; ?>
</div>

<script src="assets/js/hasil.js" defer></script>
