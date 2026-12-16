<?php
/*
 * FORWARD CHAINING (FC) - Sehatify
 * Menentukan kategori Baik / Cukup / Kurang per aspek.
 * Seluruh aturan mengikuti Dokumen Basis Pengetahuan (Bagian D).
 * File ini murni logika (tanpa database) agar mudah diuji.
 */

const FC_SKOR = ['Baik' => 3, 'Cukup' => 2, 'Kurang' => 1];

/* Urutan kode indikator per aspek (sesuai urutan pertanyaan kuesioner).
 * Aktivitas Fisik: AF01 dan AF02 digabung menjadi satu indikator AFT. */
const FC_INDIKATOR_ASPEK = [
    'Pola Tidur'      => ['SL01', 'SL02', 'SL03', 'SL04', 'SL05'],
    'Aktivitas Fisik' => ['AFT', 'AF03', 'AF04'],
    'Pola Makan'      => ['PM01', 'PM02a', 'PM02b', 'PM03', 'PM04', 'PM05'],
    'Kebiasaan Minum' => ['KM01', 'KM02', 'KM03'],
];

/* Batas total skor: >= baik => Baik; >= cukup => Cukup; selain itu Kurang. */
const FC_BATAS = [
    'Pola Tidur'      => ['baik' => 12, 'cukup' => 9],
    'Aktivitas Fisik' => ['baik' => 10, 'cukup' => 7],
    'Pola Makan'      => ['baik' => 15, 'cukup' => 10],
    'Kebiasaan Minum' => ['baik' => 8,  'cukup' => 5],
];

/* Bobot skor AFT pada total Aktivitas Fisik (AFT dihitung 2x). */
const FC_BOBOT_SKOR_AFT = 2;

/* Ambang total (frekuensi x durasi, menit/minggu) untuk AFT. */
const FC_AFT_BAIK  = 150;
const FC_AFT_CUKUP = 60;

/**
 * Kategori indikator gabungan AFT (AF01 frekuensi x AF02 durasi).
 * Nilai yang dipakai adalah nilai perhitungan (titik tengah) pilihan jawaban.
 */
function fc_kategori_aft($frekuensi, $durasi)
{
    $frekuensi = (float) $frekuensi;
    $durasi    = (float) $durasi;

    // Tidak pernah berolahraga atau tidak ada durasi => Kurang
    if ($frekuensi <= 0 || $durasi <= 0) {
        return 'Kurang';
    }

    $total = $frekuensi * $durasi;

    if ($total >= FC_AFT_BAIK) {
        return 'Baik';
    }
    if ($total >= FC_AFT_CUKUP) {
        return 'Cukup';
    }
    return 'Kurang';
}

/** Kategori akhir aspek dari total skor. */
function fc_kategori_dari_total($aspek, $total)
{
    if (!isset(FC_BATAS[$aspek])) {
        throw new InvalidArgumentException("Aspek tidak dikenal: $aspek");
    }

    if ($total >= FC_BATAS[$aspek]['baik']) {
        return 'Baik';
    }
    if ($total >= FC_BATAS[$aspek]['cukup']) {
        return 'Cukup';
    }
    return 'Kurang';
}

/**
 * Proses FC satu aspek.
 *
 * @param string $aspek              Nama aspek (kunci FC_INDIKATOR_ASPEK)
 * @param array  $kategoriIndikator  [kode_indikator => 'Baik'|'Cukup'|'Kurang']
 * @return array ['total' => int, 'kategori' => string, 'skor' => [kode => int]]
 */
function fc_hitung_aspek($aspek, array $kategoriIndikator)
{
    if (!isset(FC_INDIKATOR_ASPEK[$aspek])) {
        throw new InvalidArgumentException("Aspek tidak dikenal: $aspek");
    }

    $total = 0;
    $skor  = [];

    foreach (FC_INDIKATOR_ASPEK[$aspek] as $kode) {
        $kategori = $kategoriIndikator[$kode] ?? null;

        if (!isset(FC_SKOR[$kategori])) {
            throw new InvalidArgumentException("Kategori indikator $kode belum lengkap.");
        }

        $skor[$kode] = FC_SKOR[$kategori];
        $pengali     = ($kode === 'AFT') ? FC_BOBOT_SKOR_AFT : 1;
        $total      += $skor[$kode] * $pengali;
    }

    return [
        'total'    => $total,
        'kategori' => fc_kategori_dari_total($aspek, $total),
        'skor'     => $skor,
    ];
}
