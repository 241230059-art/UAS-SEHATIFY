<?php
/*
 * CERTAINTY FACTOR (CF) - Sehatify
 * Mengikuti Dokumen Bobot dan Perhitungan CF:
 *   CF indikator = bobot pakar x CF user (1,0)
 *   Indikator yang kategorinya SAMA dengan hasil akhir aspek => MB
 *   Indikator yang kategorinya BERBEDA                       => MD
 *   Kombinasi: CF1 + CF2 x (1 - CF1)
 *   CF aspek = MB - MD
 * MB dan MD hanya disimpan di database, TIDAK ditampilkan ke pengguna.
 */

const CF_USER = 1.0;

const CF_BOBOT = [
    'SL01' => 0.9, 'SL02' => 0.5, 'SL03' => 0.7, 'SL04' => 0.7, 'SL05' => 0.7,
    'AFT'  => 0.9, 'AF03' => 0.7, 'AF04' => 0.5,
    'PM01' => 0.5, 'PM02a' => 0.7, 'PM02b' => 0.7, 'PM03' => 0.7, 'PM04' => 0.7, 'PM05' => 0.5,
    'KM01' => 0.7, 'KM02' => 0.5, 'KM03' => 0.5,
];

/** Kombinasi dua nilai CF yang searah. */
function cf_kombinasi($cf1, $cf2)
{
    return $cf1 + $cf2 * (1 - $cf1);
}

/**
 * Hitung CF satu aspek.
 *
 * @param string $kategoriAkhir      Hasil FC aspek
 * @param array  $kategoriIndikator  [kode => kategori], urutan sesuai kuesioner
 * @return array ['mb','md','cf','kelompok'=>[kode=>'MB'|'MD'],'cf_indikator'=>[kode=>float]]
 */
function cf_hitung_aspek($kategoriAkhir, array $kategoriIndikator)
{
    $mb = 0.0;
    $md = 0.0;
    $kelompok    = [];
    $cfIndikator = [];

    foreach ($kategoriIndikator as $kode => $kategori) {
        if (!isset(CF_BOBOT[$kode])) {
            throw new InvalidArgumentException("Bobot CF untuk $kode tidak ditemukan.");
        }

        $cfi = CF_BOBOT[$kode] * CF_USER;
        $cfIndikator[$kode] = $cfi;

        if ($kategori === $kategoriAkhir) {
            $mb = cf_kombinasi($mb, $cfi);
            $kelompok[$kode] = 'MB';
        } else {
            $md = cf_kombinasi($md, $cfi);
            $kelompok[$kode] = 'MD';
        }
    }

    return [
        'mb'           => round($mb, 4),
        'md'           => round($md, 4),
        'cf'           => round($mb - $md, 4),
        'kelompok'     => $kelompok,
        'cf_indikator' => $cfIndikator,
    ];
}
