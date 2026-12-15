<?php
session_start();

require_once "../config/koneksi.php";

// Pastikan pengguna sudah login dan memiliki sesi penilaian.
if (
    !isset($_SESSION['id_pengguna']) ||
    !isset($_SESSION['id_penilaian'])
) {
    header("Location: ../pages/login.php");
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
        'lanjut' => '../pages/kuesioner_aktivitas.php'
    ],
    'aktivitas' => [
        'jumlah' => 4,
        'lanjut' => '../pages/kuesioner_makan.php'
    ],
    'makan' => [
        'jumlah' => 6,
        'lanjut' => '../pages/kuesioner_minum.php'
    ],
    'minum' => [
        'jumlah' => 3,
        'lanjut' => '../pages/hasil.php'
    ]
];

// Nama aspek sesuai jenis kuesioner.
$urutanNama = [
    'tidur' => 'Pola Tidur',
    'aktivitas' => 'Aktivitas Fisik',
    'makan' => 'Pola Makan',
    'minum' => 'Kebiasaan Minum'
];

// Validasi jenis kuesioner.
if (!isset($urutan[$jenis])) {
    exit("Jenis kuesioner tidak valid.");
}

$nama_aspek = $urutanNama[$jenis];

// Validasi jumlah jawaban.
if (
    !is_array($jawaban) ||
    count($jawaban) !== $urutan[$jenis]['jumlah']
) {
    exit("Semua pertanyaan wajib dijawab.");
}

try {

    // Aktifkan mode error MySQL agar kesalahan terdeteksi.
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // Mulai transaksi database.
    mysqli_begin_transaction($conn);

    // Periksa apakah sesi penilaian milik pengguna yang login.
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

    // Siapkan query untuk menyimpan jawaban.
    $simpan = mysqli_prepare(
        $conn,
        "INSERT INTO jawaban_penilaian
        (id_penilaian, id_pertanyaan, id_pilihan)
        SELECT ?, p.id_pertanyaan, pl.id_pilihan
        FROM pertanyaan p
        JOIN pilihan_jawaban pl
            ON p.id_pertanyaan = pl.id_pertanyaan
        JOIN indikator i
            ON p.id_indikator = i.id_indikator
        JOIN aspek_penilaian a
            ON i.id_aspek = a.id_aspek
        WHERE p.id_pertanyaan = ?
          AND pl.id_pilihan = ?
          AND a.nama_aspek = ?"
    );

    // Simpan setiap jawaban.
    foreach ($jawaban as $id_pertanyaan => $id_pilihan) {

        $id_pertanyaan = (int) $id_pertanyaan;
        $id_pilihan = (int) $id_pilihan;

        if ($id_pertanyaan <= 0 || $id_pilihan <= 0) {
            throw new Exception("ID pertanyaan atau pilihan tidak valid.");
        }

        mysqli_stmt_bind_param(
            $simpan,
            "iiis",
            $id_penilaian,
            $id_pertanyaan,
            $id_pilihan,
            $nama_aspek
        );

        mysqli_stmt_execute($simpan);

        if (mysqli_stmt_affected_rows($simpan) !== 1) {
            throw new Exception("Pilihan jawaban tidak valid.");
        }
    }

    mysqli_stmt_close($simpan);

    // Jika semua berhasil, simpan transaksi.
    mysqli_commit($conn);

    // Lanjut ke kuesioner berikutnya.
    header("Location: " . $urutan[$jenis]['lanjut']);
    exit;

} catch (Throwable $e) {

    // Batalkan penyimpanan jika terjadi kesalahan.
    mysqli_rollback($conn);

    echo "Gagal menyimpan jawaban: "
        . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
?>