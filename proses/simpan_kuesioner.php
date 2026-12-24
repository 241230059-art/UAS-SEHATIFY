<?php
session_start();

require_once "../config/koneksi.php";

// Pastikan pengguna sudah login dan memiliki sesi penilaian.
if (
    !isset($_SESSION['id_pengguna']) ||
    !isset($_SESSION['id_penilaian'])
) {
    header("Location: ../index.php?page=login");
    exit;
}

// Hanya menerima permintaan POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Permintaan tidak valid.");
}

$id_penilaian = (int) $_SESSION['id_penilaian'];
$id_pengguna = (int) $_SESSION['id_pengguna'];

$jenis = $_POST['jenis'] ?? '';
$jawaban = $_POST['jawaban'] ?? [];

// Pengaturan urutan kuesioner.
$urutan = [
    'tidur' => [
        'jumlah' => 5,
        'nama_aspek' => 'Pola Tidur',
        'lanjut' => 'kuesioner_aktivitas'
    ],
    'aktivitas' => [
        'jumlah' => 4,
        'nama_aspek' => 'Aktivitas Fisik',
        'lanjut' => 'kuesioner_makan'
    ],
    'makan' => [
        'jumlah' => 6,
        'nama_aspek' => 'Pola Makan',
        'lanjut' => 'kuesioner_minum'
    ],
    'minum' => [
        'jumlah' => 3,
        'nama_aspek' => 'Kebiasaan Minum',
        'lanjut' => 'hasil'
    ]
];

// Validasi jenis kuesioner.
if (!isset($urutan[$jenis])) {
    exit("Jenis kuesioner tidak valid.");
}

$config = $urutan[$jenis];
$nama_aspek = $config['nama_aspek'];

// Validasi jumlah jawaban.
if (
    !is_array($jawaban) ||
    count($jawaban) !== $config['jumlah']
) {
    exit("Semua pertanyaan wajib dijawab.");
}

try {

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    mysqli_begin_transaction($conn);

    // Periksa kepemilikan sesi penilaian.
    $cek = mysqli_prepare(
        $conn,
        "SELECT id_penilaian
         FROM penilaian
         WHERE id_penilaian = ? AND id_pengguna = ?"
    );

    mysqli_stmt_bind_param(
        $cek,
        "ii",
        $id_penilaian,
        $id_pengguna
    );

    mysqli_stmt_execute($cek);

    if (mysqli_stmt_get_result($cek)->num_rows !== 1) {
        throw new Exception("Sesi penilaian tidak ditemukan.");
    }

    mysqli_stmt_close($cek);

    // Periksa apakah pilihan benar-benar milik pertanyaan
    // dan aspek yang sedang dikerjakan.
    $validasi = mysqli_prepare(
        $conn,
        "SELECT 1
         FROM pertanyaan p
         JOIN pilihan_jawaban pl
             ON p.id_pertanyaan = pl.id_pertanyaan
         JOIN indikator i
             ON p.id_indikator = i.id_indikator
         JOIN aspek_penilaian a
             ON i.id_aspek = a.id_aspek
         WHERE p.id_pertanyaan = ?
           AND pl.id_pilihan = ?
           AND a.nama_aspek = ?
         LIMIT 1"
    );

    // Query simpan atau perbarui jawaban.
    $simpan = mysqli_prepare(
        $conn,
        "INSERT INTO jawaban_penilaian
            (id_penilaian, id_pertanyaan, id_pilihan)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE
            id_pilihan = VALUES(id_pilihan)"
    );

    foreach ($jawaban as $id_pertanyaan => $id_pilihan) {

        $id_pertanyaan = (int) $id_pertanyaan;
        $id_pilihan = (int) $id_pilihan;

        if ($id_pertanyaan <= 0 || $id_pilihan <= 0) {
            throw new Exception("ID pertanyaan atau pilihan tidak valid.");
        }

        // Validasi pilihan jawaban.
        mysqli_stmt_bind_param(
            $validasi,
            "iis",
            $id_pertanyaan,
            $id_pilihan,
            $nama_aspek
        );

        mysqli_stmt_execute($validasi);

        if (mysqli_stmt_get_result($validasi)->num_rows !== 1) {
            throw new Exception(
                "Pilihan jawaban tidak sesuai dengan pertanyaan."
            );
        }

        // Simpan jawaban atau perbarui jika sudah ada.
        mysqli_stmt_bind_param(
            $simpan,
            "iii",
            $id_penilaian,
            $id_pertanyaan,
            $id_pilihan
        );

        mysqli_stmt_execute($simpan);
    }

    mysqli_stmt_close($validasi);
    mysqli_stmt_close($simpan);

    // Simpan seluruh transaksi.
    mysqli_commit($conn);

    // Arahkan ke halaman berikutnya melalui index.php.
    header(
        "Location: ../index.php?page=" . $config['lanjut']
    );
    exit;

} catch (Throwable $e) {

    mysqli_rollback($conn);

    echo "Gagal menyimpan jawaban: "
        . htmlspecialchars(
            $e->getMessage(),
            ENT_QUOTES,
            'UTF-8'
        );
}
?>