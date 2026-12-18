<?php
/*
 * Teks rekomendasi dan deskripsi singkat per aspek dan kategori.
 * Sumber: Dokumen Basis Pengetahuan (Bagian D, aturan Tahap 3 dan
 * kalimat "Indikasi ... baik/cukup/kurang"). Teks tidak boleh diubah
 * tanpa mengubah dokumen basis pengetahuan.
 *
 * Pemakaian: $rekomendasi = require 'data/rekomedasi.php';
 *            $rekomendasi['Pola Tidur']['Baik']['rekomendasi'];
 */
return [
    'Pola Tidur' => [
        'Kurang' => [
            'deskripsi'    => 'Indikasi pola tidur kurang.',
            'rekomendasi'  => 'Waktu tidurmu sepertinya belum cukup. Coba majukan jam tidur pelan-pelan dan kurangi layar sebelum tidur.',
        ],
        'Cukup' => [
            'deskripsi'    => 'Indikasi pola tidur cukup.',
            'rekomendasi'  => 'Pola tidurmu sudah lumayan. Jam tidur yang lebih teratur bisa membuatnya lebih baik.',
        ],
        'Baik' => [
            'deskripsi'    => 'Indikasi pola tidur baik.',
            'rekomendasi'  => 'Pola tidurmu sudah baik. Pertahankan kebiasaan ini ya.',
        ],
    ],
    'Aktivitas Fisik' => [
        'Kurang' => [
            'deskripsi'    => 'Indikasi aktivitas fisik kurang.',
            'rekomendasi'  => 'Kamu masih sedikit bergerak. Mulai dari yang ringan, seperti jalan santai atau naik tangga.',
        ],
        'Cukup' => [
            'deskripsi'    => 'Indikasi aktivitas fisik cukup.',
            'rekomendasi'  => 'Aktivitas fisikmu sudah berjalan. Coba tambah sedikit waktu bergerak atau kurangi duduk terlalu lama.',
        ],
        'Baik' => [
            'deskripsi'    => 'Indikasi aktivitas fisik baik.',
            'rekomendasi'  => 'Aktivitas fisikmu sudah baik. Terus pertahankan, dan sesekali bangun dari kursi saat belajar.',
        ],
    ],
    'Pola Makan' => [
        'Kurang' => [
            'deskripsi'    => 'Indikasi pola makan kurang.',
            'rekomendasi'  => 'Pola makanmu masih bisa diperbaiki. Coba biasakan sarapan dan tambah buah serta sayur.',
        ],
        'Cukup' => [
            'deskripsi'    => 'Indikasi pola makan cukup.',
            'rekomendasi'  => 'Pola makanmu sudah cukup baik. Lebih rutin sarapan dan makan buah serta sayur akan membantu.',
        ],
        'Baik' => [
            'deskripsi'    => 'Indikasi pola makan baik.',
            'rekomendasi'  => 'Pola makanmu sudah baik. Pertahankan kebiasaan makan yang teratur dan seimbang ini.',
        ],
    ],
    'Kebiasaan Minum' => [
        'Kurang' => [
            'deskripsi'    => 'Indikasi kebiasaan minum kurang.',
            'rekomendasi'  => 'Konsumsi air putihmu masih sedikit. Coba bawa botol minum dan minum secara berkala.',
        ],
        'Cukup' => [
            'deskripsi'    => 'Indikasi kebiasaan minum cukup.',
            'rekomendasi'  => 'Kebiasaan minummu sudah lumayan. Minum lebih teratur sepanjang hari akan membantu.',
        ],
        'Baik' => [
            'deskripsi'    => 'Indikasi kebiasaan minum baik.',
            'rekomendasi'  => 'Kebiasaan minummu sudah baik. Lanjutkan ya.',
        ],
    ],
];
