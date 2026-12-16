<?php
/*
 * Unduh hasil penilaian dalam format PDF (tanpa library tambahan).
 * Pemakaian: proses/unduh_hasil.php?id=12
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../logika/helpers.php';

$idPengguna = (int) ($_SESSION['id_pengguna'] ?? 0);
if ($idPengguna === 0) {
    header('Location: ../index.php?page=login');
    exit;
}

$id = (int) ($_GET['id'] ?? $_SESSION['id_penilaian'] ?? 0);

try {
    $hasil = $id ? sh_ambil_hasil(sh_db(), $id, $idPengguna) : null;
} catch (Throwable $e) {
    $hasil = null;
}

if (!$hasil) {
    header('Location: ../index.php?page=riwayat');
    exit;
}

/* ================= Penulis PDF sederhana (Helvetica, A4) ================= */
class SehatifyPdf
{
    const W = 595, H = 842, MARGIN = 50;

    private array $halaman = [];
    private string $isi = '';
    public float $y = 0.0;

    // Lebar karakter Helvetica (per 1000 satuan) untuk ASCII 32..126
    private static array $lebar = [
        278,278,355,556,556,889,667,191,333,333,389,584,278,333,278,278,
        556,556,556,556,556,556,556,556,556,556,278,278,584,584,584,556,
        1015,667,667,722,722,667,611,778,722,278,500,667,556,833,722,778,
        667,778,722,667,611,722,667,944,667,667,611,278,278,278,469,556,
        333,556,556,500,556,556,278,556,556,222,222,500,222,833,556,556,
        556,556,333,500,278,556,500,722,500,500,500,334,260,334,584,
    ];

    public function __construct()
    {
        $this->halamanBaru();
    }

    public function halamanBaru(): void
    {
        if ($this->isi !== '') {
            $this->halaman[] = $this->isi;
        }
        $this->isi = '';
        $this->y = self::H - self::MARGIN;
    }

    private static function ke1252(string $s): string
    {
        $s = str_replace(["\u{2019}", "\u{2013}", "\u{2014}"], ["'", '-', '-'], $s);
        $o = @iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $s);
        return $o === false ? $s : $o;
    }

    private static function esc(string $s): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $s);
    }

    public function lebarTeks(string $s, float $ukuran, bool $tebal = false): float
    {
        $s = self::ke1252($s);
        $total = 0;
        for ($i = 0, $n = strlen($s); $i < $n; $i++) {
            $c = ord($s[$i]);
            $total += ($c >= 32 && $c <= 126) ? self::$lebar[$c - 32] : 556;
        }
        return $total / 1000 * $ukuran * ($tebal ? 1.06 : 1);
    }

    private static function warna(string $hex): string
    {
        $hex = ltrim($hex, '#');
        return sprintf('%.3F %.3F %.3F', hexdec(substr($hex, 0, 2)) / 255, hexdec(substr($hex, 2, 2)) / 255, hexdec(substr($hex, 4, 2)) / 255);
    }

    public function teks(float $x, float $y, string $s, float $ukuran = 10, bool $tebal = false, string $warna = '#252525'): void
    {
        $this->isi .= sprintf("BT /%s %.1F Tf %s rg %.2F %.2F Td (%s) Tj ET\n",
            $tebal ? 'F2' : 'F1', $ukuran, self::warna($warna), $x, $y, self::esc(self::ke1252($s)));
    }

    public function kotak(float $x, float $y, float $w, float $h, string $warna): void
    {
        $this->isi .= sprintf("%s rg %.2F %.2F %.2F %.2F re f\n", self::warna($warna), $x, $y, $w, $h);
    }

    public function garis(float $x1, float $y1, float $x2, float $y2, string $warna = '#E5E7EB'): void
    {
        $this->isi .= sprintf("%s RG 0.8 w %.2F %.2F m %.2F %.2F l S\n", self::warna($warna), $x1, $y1, $x2, $y2);
    }

    /** Bungkus teks per kata sesuai lebar. */
    public function bungkus(string $s, float $ukuran, float $lebarMaks, bool $tebal = false): array
    {
        $baris = [];
        $kini = '';
        foreach (preg_split('/\s+/', trim($s)) as $kata) {
            $coba = $kini === '' ? $kata : "$kini $kata";
            if ($kini !== '' && $this->lebarTeks($coba, $ukuran, $tebal) > $lebarMaks) {
                $baris[] = $kini;
                $kini = $kata;
            } else {
                $kini = $coba;
            }
        }
        if ($kini !== '') {
            $baris[] = $kini;
        }
        return $baris;
    }

    /** Paragraf; pindah halaman otomatis. Mengembalikan y baru. */
    public function paragraf(string $s, float $ukuran = 10, ?float $x = null, ?float $lebar = null, string $warna = '#252525', bool $tebal = false): void
    {
        $x = $x ?? self::MARGIN;
        $lebar = $lebar ?? (self::W - 2 * self::MARGIN);
        foreach ($this->bungkus($s, $ukuran, $lebar, $tebal) as $b) {
            $this->pastikanRuang($ukuran * 1.6);
            $this->y -= $ukuran * 1.5;
            $this->teks($x, $this->y, $b, $ukuran, $tebal, $warna);
        }
    }

    public function pastikanRuang(float $tinggi): void
    {
        if ($this->y - $tinggi < self::MARGIN + 20) {
            $this->halamanBaru();
        }
    }

    public function keluarkan(): string
    {
        $this->halaman[] = $this->isi;

        $obj = [];
        $obj[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $kids = [];
        $n = count($this->halaman);
        for ($i = 0; $i < $n; $i++) {
            $kids[] = (6 + $i * 2) . ' 0 R';
        }
        $obj[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . $n . ' >>';
        $obj[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $obj[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        foreach ($this->halaman as $i => $isi) {
            $footer = sprintf("BT /F1 8 Tf %s rg %.2F 30 Td (%s) Tj ET\n", self::warna('#6B7280'), self::MARGIN,
                self::esc('Sehatify - hasil ini bersifat edukatif dan bukan diagnosis medis. Halaman ' . ($i + 1) . ' dari ' . $n));
            $stream = $isi . $footer;
            $idKonten = 4 + $i * 2 + 1;
            $idHal = $idKonten + 1;
            $obj[$idKonten] = '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . "endstream";
            $obj[$idHal] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' . self::W . ' ' . self::H . '] '
                . '/Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents ' . $idKonten . ' 0 R >>';
        }

        ksort($obj);
        $pdf = "%PDF-1.4\n";
        $offset = [];
        foreach ($obj as $no => $isi) {
            $offset[$no] = strlen($pdf);
            $pdf .= "$no 0 obj\n$isi\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= 'xref
0 ' . (count($obj) + 1) . "\n0000000000 65535 f \n";
        foreach ($obj as $no => $_) {
            $pdf .= sprintf("%010d 00000 n \n", $offset[$no]);
        }
        $pdf .= 'trailer
<< /Size ' . (count($obj) + 1) . " /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
        return $pdf;
    }
}

/* ================= Isi dokumen ================= */
$p  = $hasil['penilaian'];
$pdf = new SehatifyPdf();
$kiri = SehatifyPdf::MARGIN;
$lebarIsi = SehatifyPdf::W - 2 * $kiri;
$warnaKategori = ['Baik' => '#16834A', 'Cukup' => '#EAB308', 'Kurang' => '#DC2626'];

// Header hijau
$pdf->kotak(0, SehatifyPdf::H - 90, SehatifyPdf::W, 90, '#16834A');
$pdf->teks($kiri, SehatifyPdf::H - 45, 'Sehatify', 22, true, '#FFFFFF');
$pdf->teks($kiri, SehatifyPdf::H - 66, 'Hasil Penilaian Pola Hidup Sehat', 11, false, '#DDF3E3');
$pdf->y = SehatifyPdf::H - 110;

// Data penilaian
foreach ([
    'Nama'            => $p['nama_lengkap'],
    'Usia'            => $p['usia'] . ' tahun',
    'Jenis kelamin'   => $p['jenis_kelamin'],
    'Tanggal penilaian' => sh_format_tanggal($p['tanggal_penilaian']),
] as $label => $nilai) {
    $pdf->y -= 15;
    $pdf->teks($kiri, $pdf->y, $label, 10, false, '#6B7280');
    $pdf->teks($kiri + 120, $pdf->y, (string) $nilai, 10, true);
}
$pdf->y -= 10;
$pdf->garis($kiri, $pdf->y, $kiri + $lebarIsi, $pdf->y);

$pdf->y -= 10;
$pdf->paragraf($hasil['pesan'], 11, $kiri, $lebarIsi, '#116B3C', true);

// Ringkasan per aspek
$pdf->y -= 12;
$pdf->teks($kiri, $pdf->y - 14, 'Ringkasan Hasil', 14, true);
$pdf->y -= 24;

foreach ($hasil['aspek'] as $nama => $a) {
    $pdf->pastikanRuang(70);
    $tinggi = 62;
    $atas = $pdf->y;
    $pdf->kotak($kiri, $atas - $tinggi, $lebarIsi, $tinggi, '#F3F5F3');
    $pdf->kotak($kiri, $atas - $tinggi, 5, $tinggi, $warnaKategori[$a['kategori']]);
    $pdf->teks($kiri + 16, $atas - 18, $nama, 12, true);
    $pdf->teks($kiri + 16, $atas - 34, $a['deskripsi'], 9, false, '#6B7280');
    $pdf->teks($kiri + 16, $atas - 50, 'Nilai Certainty Factor (CF): ' . sh_format_cf($a['cf']), 9, false, '#252525');
    $lbl = $a['kategori'];
    $lw = $pdf->lebarTeks($lbl, 11, true);
    $pdf->teks($kiri + $lebarIsi - $lw - 14, $atas - 20, $lbl, 11, true, $warnaKategori[$a['kategori']]);
    $pdf->y = $atas - $tinggi - 8;
}

// Rekomendasi
$pdf->y -= 8;
$pdf->pastikanRuang(40);
$pdf->teks($kiri, $pdf->y - 14, 'Rekomendasi untuk Kamu', 14, true);
$pdf->y -= 20;
foreach ($hasil['aspek'] as $nama => $a) {
    $pdf->pastikanRuang(50);
    $pdf->y -= 6;
    $pdf->paragraf($nama . ' (' . $a['kategori'] . ')', 10, $kiri, $lebarIsi, $warnaKategori[$a['kategori']], true);
    $pdf->paragraf($a['rekomendasi'], 10, $kiri, $lebarIsi);
}

// Penjelasan CF dan catatan
$pdf->y -= 14;
$pdf->pastikanRuang(110);
$pdf->teks($kiri, $pdf->y - 14, 'Tentang Nilai CF', 12, true);
$pdf->y -= 18;
$pdf->paragraf('Nilai CF menunjukkan seberapa yakin sistem terhadap kategori hasil. Nilai positif berarti jawabanmu lebih banyak mendukung kategori tersebut, nilai 0 berarti bukti terbagi rata, dan nilai negatif berarti jawabanmu lebih banyak bertentangan dengan kategori tersebut. CF bukan skor kesehatan dan bukan diagnosis.', 9, $kiri, $lebarIsi, '#6B7280');
$pdf->y -= 6;
$pdf->paragraf('Rekomendasi bersifat umum dan bukan pengganti konsultasi tenaga kesehatan.', 9, $kiri, $lebarIsi, '#6B7280');

$isiPdf = $pdf->keluarkan();

if (ob_get_length()) {
    ob_end_clean();
}
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="Hasil_Sehatify_' . date('Ymd', strtotime($p['tanggal_penilaian'])) . '.pdf"');
header('Content-Length: ' . strlen($isiPdf));
echo $isiPdf;
exit;
