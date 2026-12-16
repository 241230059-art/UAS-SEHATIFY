<?php

$kuesioner = [

    'tidur' => [
        'judul' => 'Kuesioner Pola Tidur',
        'kode' => 'SL',
        'pertanyaan' => [
            [
                'teks' => 'Berapa lama rata-rata waktu tidur Anda setiap malam?',
                'pilihan' => [
                    ['teks' => 'Kurang dari 5 jam', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => '5–6 jam', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => '7–8 jam', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ],
            [
                'teks' => 'Apakah Anda tidur melewati pukul 23.00?',
                'pilihan' => [
                    ['teks' => 'Selalu', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => 'Kadang-kadang', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Tidak pernah', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ],
            [
                'teks' => 'Seberapa sering Anda terbangun ketika tidur?',
                'pilihan' => [
                    ['teks' => 'Sering', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => 'Kadang-kadang', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Jarang atau tidak pernah', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ],
            [
                'teks' => 'Bagaimana kondisi tubuh Anda ketika bangun tidur?',
                'pilihan' => [
                    ['teks' => 'Tidak segar', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => 'Cukup segar', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Sangat segar', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ],
            [
                'teks' => 'Seberapa sering Anda merasa mengantuk pada siang hari?',
                'pilihan' => [
                    ['teks' => 'Sering', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => 'Kadang-kadang', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Jarang atau tidak pernah', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ]
        ]
    ],

    'aktivitas' => [
        'judul' => 'Kuesioner Aktivitas Fisik',
        'kode' => 'AF',
        'pertanyaan' => [
            [
                'teks' => 'Seberapa sering Anda melakukan aktivitas fisik dalam satu minggu?',
                'pilihan' => [
                    ['teks' => 'Tidak pernah', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => '1–2 kali', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => '3 kali atau lebih', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ],
            [
                'teks' => 'Berapa lama waktu yang Anda habiskan setiap kali beraktivitas fisik?',
                'pilihan' => [
                    ['teks' => 'Kurang dari 15 menit', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => '15–30 menit', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Lebih dari 30 menit', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ],
            [
                'teks' => 'Berapa lama Anda duduk atau berbaring ketika terjaga dalam sehari?',
                'pilihan' => [
                    ['teks' => 'Lebih dari 10 jam', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => '6–10 jam', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Kurang dari 6 jam', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ],
            [
                'teks' => 'Seberapa sering Anda melakukan aktivitas ringan dalam sehari?',
                'pilihan' => [
                    ['teks' => 'Jarang', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => 'Kadang-kadang', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Sering', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ]
        ]
    ],

    'makan' => [
        'judul' => 'Kuesioner Pola Makan',
        'kode' => 'PM',
        'pertanyaan' => [
            [
                'teks' => 'Seberapa sering Anda sarapan dalam satu minggu?',
                'pilihan' => [
                    ['teks' => 'Jarang', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => 'Beberapa kali', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Setiap hari', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ],
            [
                'teks' => 'Seberapa sering Anda mengonsumsi buah?',
                'pilihan' => [
                    ['teks' => 'Jarang', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => 'Beberapa kali', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Setiap hari', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ],
            [
                'teks' => 'Seberapa sering Anda mengonsumsi sayur?',
                'pilihan' => [
                    ['teks' => 'Jarang', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => 'Beberapa kali', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Setiap hari', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ],
            [
                'teks' => 'Seberapa sering Anda mengonsumsi makanan cepat saji?',
                'pilihan' => [
                    ['teks' => 'Sering', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => 'Kadang-kadang', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Jarang', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ],
            [
                'teks' => 'Seberapa sering Anda mengonsumsi makanan atau minuman manis?',
                'pilihan' => [
                    ['teks' => 'Sering', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => 'Kadang-kadang', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Jarang', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ],
            [
                'teks' => 'Bagaimana keteraturan waktu makan Anda setiap hari?',
                'pilihan' => [
                    ['teks' => 'Tidak teratur', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => 'Cukup teratur', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Teratur', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ]
        ]
    ],

    'minum' => [
        'judul' => 'Kuesioner Kebiasaan Minum',
        'kode' => 'KM',
        'pertanyaan' => [
            [
                'teks' => 'Berapa banyak air putih yang Anda konsumsi setiap hari?',
                'pilihan' => [
                    ['teks' => 'Kurang dari 2 gelas', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => '3–5 gelas', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => '6–8 gelas', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ],
            [
                'teks' => 'Ketika merasa haus, seberapa sering Anda memilih minuman manis daripada air putih?',
                'pilihan' => [
                    ['teks' => 'Sering', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => 'Kadang-kadang', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Jarang', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ],
            [
                'teks' => 'Bagaimana kebiasaan minum air putih sepanjang hari?',
                'pilihan' => [
                    ['teks' => 'Tidak teratur', 'kategori' => 'Kurang', 'skor' => 1],
                    ['teks' => 'Cukup teratur', 'kategori' => 'Cukup', 'skor' => 2],
                    ['teks' => 'Teratur', 'kategori' => 'Baik', 'skor' => 3]
                ]
            ]
        ]
    ]

];