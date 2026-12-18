<?php
/*
 * HELPER KHUSUS Dashboard, Hasil, dan Riwayat (Anggota 3).
 * Berisi akses database + pemanggilan FC dan CF.
 * Semua fungsi berawalan "sh_" agar tidak bentrok dengan includes/helpers.php.
 */

require_once __DIR__ . '/forward_chaining.php';
require_once __DIR__ . '/certainty_factor.php';

const SH_ASPEK = ['Pola Tidur', 'Aktivitas Fisik', 'Pola Makan', 'Kebiasaan Minum'];

/* Jumlah pertanyaan yang harus terjawab per aspek (sesuai kuesioner). */
const SH_JUMLAH_PERTANYAAN = [
    'Pola Tidur' => 5, 'Aktivitas Fisik' => 4, 'Pola Makan' => 6, 'Kebiasaan Minum' => 3,
];

if (!function_exists('e')) {
    /** @param mixed $teks */
    function e($teks)
    {
        return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
    }
}

/** Koneksi database ($conn atau $koneksi dari config/koneksi.php). */
function sh_db()
{
    global $conn, $koneksi;
    return $conn ?? $koneksi ?? null;
}

/* ---------- Format tampilan ---------- */

function sh_format_cf(float $cf): string
{
    return number_format((float) $cf, 4, ',', '.');
}

function sh_format_tanggal(string $waktu, bool $denganJam = true): string
{
    $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
              'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($waktu);
    if (!$t) {
        return '-';
    }
    $teks = date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
    return $denganJam ? $teks . ', ' . date('H.i', $t) : $teks;
}

function sh_kelas_kategori(?string $kategori): string
{
    return ['Baik' => 'baik', 'Cukup' => 'cukup', 'Kurang' => 'kurang'][$kategori] ?? 'cukup';
}

function sh_ikon_aspek(string $aspek): string
{
    return ['Pola Tidur' => '☾', 'Aktivitas Fisik' => '♟', 'Pola Makan' => '♨', 'Kebiasaan Minum' => '♧'][$aspek] ?? '•';
}

/** Pesan utama di halaman hasil (teks antarmuka, bukan aturan pakar). */
function sh_pesan_utama(array $aspek)
{
    $kurang = [];
    $baik   = 0;
    foreach ($aspek as $nama => $a) {
        if ($a['kategori'] === 'Kurang') {
            $kurang[] = $nama;
        }
        if ($a['kategori'] === 'Baik') {
            $baik++;
        }
    }
    if ($baik === count($aspek)) {
        return 'Keren! Semua aspek pola hidupmu sudah baik. Pertahankan ya!';
    }
    if ($kurang) {
        return 'Ada yang masih bisa diperbaiki, mulai pelan-pelan dari ' . implode(', ', $kurang) . ' ya!';
    }
    return 'Pola hidupmu sudah lumayan. Sedikit lagi menuju lebih baik!';
}

/* ---------- Perhitungan penilaian (FC + CF) ---------- */

/**
 * Ambil jawaban penilaian, dikelompokkan per aspek dan diurutkan menurut
 * urutan pertanyaan. Jika satu pertanyaan terjawab lebih dari sekali,
 * jawaban terbaru yang dipakai.
 */
function sh_ambil_jawaban(mysqli $db, int $idPenilaian): array
{
    $sql = "SELECT a.id_aspek, a.nama_aspek, p.id_pertanyaan, p.id_indikator,
                   pl.kategori_indikator, pl.skor, pl.nilai_perhitungan
            FROM jawaban_penilaian jp
            INNER JOIN pertanyaan p        ON p.id_pertanyaan = jp.id_pertanyaan
            INNER JOIN pilihan_jawaban pl  ON pl.id_pilihan   = jp.id_pilihan
            INNER JOIN indikator i         ON i.id_indikator  = p.id_indikator
            INNER JOIN aspek_penilaian a   ON a.id_aspek      = i.id_aspek
            WHERE jp.id_penilaian = ?
            ORDER BY jp.id_jawaban ASC";

    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $idPenilaian);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    $perPertanyaan = []; // jawaban terbaru menimpa yang lama
    while ($r = mysqli_fetch_assoc($res)) {
        $perPertanyaan[$r['id_pertanyaan']] = $r;
    }
    mysqli_stmt_close($stmt);

    // Urutan pertanyaan di dalam aspek
    $urutan = [];
    $res = mysqli_query($db, "SELECT id_pertanyaan, urutan FROM pertanyaan");
    while ($r = mysqli_fetch_assoc($res)) {
        $urutan[$r['id_pertanyaan']] = (int) $r['urutan'];
    }

    $perAspek = [];
    foreach ($perPertanyaan as $idp => $r) {
        $r['urutan'] = $urutan[$idp] ?? (int) $idp;
        $perAspek[$r['nama_aspek']][] = $r;
    }
    foreach ($perAspek as &$daftar) {
        usort($daftar, function ($x, $y) {
            return [$x['urutan'], $x['id_pertanyaan']] <=> [$y['urutan'], $y['id_pertanyaan']];
        });
    }
    unset($daftar);

    return $perAspek;
}

/** Kategori indikator: pakai kategori_indikator, atau turunkan dari skor 3/2/1. */
function sh_kategori_pilihan(array $r)
{
    if (isset(FC_SKOR[$r['kategori_indikator'] ?? ''])) {
        return $r['kategori_indikator'];
    }
    return [3 => 'Baik', 2 => 'Cukup', 1 => 'Kurang'][(int) $r['skor']] ?? null;
}

/**
 * Jalankan FC + CF dari data jawaban, hasilnya siap disimpan.
 * @return array [nama_aspek => ['id_aspek','total','kategori','cf','mb','md',
 *                               'indikator'=>[kode=>[id_indikator,kategori,skor,cf,kelompok]]]]
 */
function sh_proses_penilaian(array $jawabanPerAspek)
{
    $hasil = [];

    foreach (SH_ASPEK as $aspek) {
        $baris = $jawabanPerAspek[$aspek] ?? [];

        if (count($baris) !== SH_JUMLAH_PERTANYAAN[$aspek]) {
            throw new RuntimeException("Jawaban aspek $aspek belum lengkap.");
        }

        $kategori = [];
        $idIndikator = [];

        if ($aspek === 'Aktivitas Fisik') {
            // Urutan: AF01 (frekuensi), AF02 (durasi), AF03, AF04
            [$af1, $af2, $af3, $af4] = $baris;
            if ($af1['nilai_perhitungan'] === null || $af2['nilai_perhitungan'] === null) {
                throw new RuntimeException('nilai_perhitungan AF01/AF02 belum terisi di tabel pilihan_jawaban.');
            }
            $kategori['AFT']  = fc_kategori_aft($af1['nilai_perhitungan'], $af2['nilai_perhitungan']);
            $kategori['AF03'] = sh_kategori_pilihan($af3);
            $kategori['AF04'] = sh_kategori_pilihan($af4);
            $idIndikator = ['AFT' => $af1['id_indikator'], 'AF03' => $af3['id_indikator'], 'AF04' => $af4['id_indikator']];
        } else {
            $kode = FC_INDIKATOR_ASPEK[$aspek];
            foreach ($kode as $i => $k) {
                $kategori[$k]    = sh_kategori_pilihan($baris[$i]);
                $idIndikator[$k] = $baris[$i]['id_indikator'];
            }
        }

        $fc = fc_hitung_aspek($aspek, $kategori);
        $cf = cf_hitung_aspek($fc['kategori'], $kategori);

        $indikator = [];
        foreach ($kategori as $k => $kat) {
            $indikator[$k] = [
                'id_indikator' => (int) $idIndikator[$k],
                'kategori'     => $kat,
                'skor'         => $fc['skor'][$k],
                'cf'           => $cf['cf_indikator'][$k],
                'kelompok'     => $cf['kelompok'][$k],
            ];
        }

        $hasil[$aspek] = [
            'id_aspek'  => (int) $baris[0]['id_aspek'],
            'total'     => $fc['total'],
            'kategori'  => $fc['kategori'],
            'cf'        => $cf['cf'],
            'mb'        => $cf['mb'],
            'md'        => $cf['md'],
            'indikator' => $indikator,
        ];
    }

    return $hasil;
}

/** Apakah penilaian milik pengguna ini? */
function sh_penilaian_milik(mysqli $db, int $idPenilaian, int $idPengguna): bool
{
    $stmt = mysqli_prepare($db, "SELECT 1 FROM penilaian WHERE id_penilaian = ? AND id_pengguna = ?");
    mysqli_stmt_bind_param($stmt, 'ii', $idPenilaian, $idPengguna);
    mysqli_stmt_execute($stmt);
    $ada = mysqli_stmt_get_result($stmt)->num_rows > 0;
    mysqli_stmt_close($stmt);
    return $ada;
}

/**
 * Pastikan hasil penilaian sudah dihitung dan disimpan.
 * Aman dipanggil berulang: bila 4 hasil aspek sudah ada, tidak dihitung ulang.
 */
function sh_pastikan_hasil(mysqli $db, int $idPenilaian): void
{
    $res = mysqli_query($db, "SELECT COUNT(DISTINCT id_aspek) AS n FROM hasil_aspek WHERE id_penilaian = " . (int) $idPenilaian);
    if ((int) mysqli_fetch_assoc($res)['n'] >= 4) {
        return;
    }

    $hasil = sh_proses_penilaian(sh_ambil_jawaban($db, $idPenilaian));

    mysqli_begin_transaction($db);
    try {
        foreach (['hasil_indikator', 'hasil_aspek'] as $tabel) {
            mysqli_query($db, "DELETE FROM $tabel WHERE id_penilaian = " . (int) $idPenilaian);
        }

        $stmtI = mysqli_prepare($db, "INSERT INTO hasil_indikator
            (id_penilaian, id_indikator, kategori_indikator, skor_indikator, nilai_cf_indikator, kelompok_cf)
            VALUES (?, ?, ?, ?, ?, ?)");
        $stmtA = mysqli_prepare($db, "INSERT INTO hasil_aspek
            (id_penilaian, id_aspek, total_skor, kategori_akhir, nilai_mb, nilai_md, nilai_cf)
            VALUES (?, ?, ?, ?, ?, ?, ?)");

        foreach ($hasil as $a) {
            foreach ($a['indikator'] as $i) {
                mysqli_stmt_bind_param($stmtI, 'iisids', $idPenilaian, $i['id_indikator'],
                    $i['kategori'], $i['skor'], $i['cf'], $i['kelompok']);
                mysqli_stmt_execute($stmtI);
            }
            mysqli_stmt_bind_param($stmtA, 'iiisddd', $idPenilaian, $a['id_aspek'], $a['total'],
                $a['kategori'], $a['mb'], $a['md'], $a['cf']);
            mysqli_stmt_execute($stmtA);
        }

        mysqli_commit($db);
    } catch (Throwable $e) {
        mysqli_rollback($db);
        throw $e;
    }
}

/* ---------- Pengambilan data untuk halaman ---------- */

/**
 * Ambil hasil lengkap satu penilaian milik pengguna (tanpa MB/MD).
 * @return array|null
 */
function sh_ambil_hasil(mysqli $db, int $idPenilaian, int $idPengguna): ?array
{
    $stmt = mysqli_prepare($db, "SELECT id_penilaian, nama_lengkap, usia, jenis_kelamin, tanggal_penilaian
                                 FROM penilaian WHERE id_penilaian = ? AND id_pengguna = ?");
    mysqli_stmt_bind_param($stmt, 'ii', $idPenilaian, $idPengguna);
    mysqli_stmt_execute($stmt);
    $penilaian = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$penilaian) {
        return null;
    }

    sh_pastikan_hasil($db, $idPenilaian);

    $stmt = mysqli_prepare($db, "SELECT a.nama_aspek, ha.total_skor, ha.kategori_akhir, ha.nilai_cf
                                 FROM hasil_aspek ha
                                 INNER JOIN aspek_penilaian a ON a.id_aspek = ha.id_aspek
                                 WHERE ha.id_penilaian = ?");
    mysqli_stmt_bind_param($stmt, 'i', $idPenilaian);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    $baris = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $baris[$r['nama_aspek']] = $r;
    }
    mysqli_stmt_close($stmt);

    $teks = require __DIR__ . '/../data/rekomedasi.php';

    $aspek = [];
    foreach (SH_ASPEK as $nama) { // urutan tetap
        if (!isset($baris[$nama])) {
            continue;
        }
        $kategori = $baris[$nama]['kategori_akhir'];
        $aspek[$nama] = [
            'kategori'    => $kategori,
            'cf'          => (float) $baris[$nama]['nilai_cf'],
            'deskripsi'   => $teks[$nama][$kategori]['deskripsi'],
            'rekomendasi' => $teks[$nama][$kategori]['rekomendasi'],
        ];
    }

    return ['penilaian' => $penilaian, 'aspek' => $aspek, 'pesan' => sh_pesan_utama($aspek)];
}

/** ID penilaian terbaru yang sudah lengkap milik pengguna (atau null). */
function sh_penilaian_terakhir(mysqli $db, int $idPengguna): ?int
{
    $daftar = sh_ambil_riwayat($db, $idPengguna, null, 'terbaru');
    return $daftar ? (int) $daftar[0]['id'] : null;
}

/**
 * Hitung otomatis penilaian yang jawabannya sudah lengkap (semua pertanyaan
 * terjawab) tetapi hasilnya belum tersimpan, misalnya halaman hasil tidak
 * sempat dibuka. Penilaian yang gagal dihitung dilewati.
 */
function sh_hitung_yang_tertunda(mysqli $db, int $idPengguna): void
{
    $totalPertanyaan = array_sum(SH_JUMLAH_PERTANYAAN);

    $sql = "SELECT p.id_penilaian FROM penilaian p
            WHERE p.id_pengguna = ?
              AND (SELECT COUNT(DISTINCT ha.id_aspek) FROM hasil_aspek ha WHERE ha.id_penilaian = p.id_penilaian) < 4
              AND (SELECT COUNT(DISTINCT jp.id_pertanyaan) FROM jawaban_penilaian jp WHERE jp.id_penilaian = p.id_penilaian) >= ?";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $idPengguna, $totalPertanyaan);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    $daftar = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $daftar[] = (int) $r['id_penilaian'];
    }
    mysqli_stmt_close($stmt);

    foreach ($daftar as $id) {
        try {
            sh_pastikan_hasil($db, $id);
        } catch (Throwable $e) {
            // dilewati; tidak mengganggu tampilan riwayat
        }
    }
}

/**
 * Riwayat penilaian yang sudah selesai (memiliki 4 hasil aspek).
 * @param string|null $tanggal  format YYYY-MM-DD, atau null
 * @param string      $urut     'terbaru' | 'terlama'
 */
function sh_ambil_riwayat(mysqli $db, int $idPengguna, ?string $tanggal = null, string $urut = 'terbaru'): array
{
    sh_hitung_yang_tertunda($db, $idPengguna);

    $sql = "SELECT p.id_penilaian, p.tanggal_penilaian,
                   MAX(CASE WHEN a.nama_aspek = 'Pola Tidur'      THEN ha.kategori_akhir END) AS tidur,
                   MAX(CASE WHEN a.nama_aspek = 'Aktivitas Fisik' THEN ha.kategori_akhir END) AS aktivitas,
                   MAX(CASE WHEN a.nama_aspek = 'Pola Makan'      THEN ha.kategori_akhir END) AS makan,
                   MAX(CASE WHEN a.nama_aspek = 'Kebiasaan Minum' THEN ha.kategori_akhir END) AS minum
            FROM penilaian p
            INNER JOIN hasil_aspek ha      ON ha.id_penilaian = p.id_penilaian
            INNER JOIN aspek_penilaian a   ON a.id_aspek = ha.id_aspek
            WHERE p.id_pengguna = ?";
    $tipe  = 'i';
    $param = [$idPengguna];

    if ($tanggal !== null && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        $sql    .= " AND DATE(p.tanggal_penilaian) = ?";
        $tipe   .= 's';
        $param[] = $tanggal;
    }

    $arah = ($urut === 'terlama') ? 'ASC' : 'DESC';
    $sql .= " GROUP BY p.id_penilaian, p.tanggal_penilaian
              HAVING COUNT(DISTINCT ha.id_aspek) = 4
              ORDER BY p.tanggal_penilaian $arah, p.id_penilaian $arah";

    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    $data = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $data[] = [
            'id'        => (int) $r['id_penilaian'],
            'tanggal'   => sh_format_tanggal($r['tanggal_penilaian']),
            'tidur'     => $r['tidur'],
            'aktivitas' => $r['aktivitas'],
            'makan'     => $r['makan'],
            'minum'     => $r['minum'],
        ];
    }
    mysqli_stmt_close($stmt);

    return $data;
}
