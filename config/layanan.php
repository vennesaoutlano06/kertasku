<?php

return [
    // Urutan status pesanan
    'status' => ['menunggu', 'dijemput', 'ditimbang', 'selesai'],

    'tipe_customer' => ['Perseorangan', 'Instansi'],

    'metode' => ['Pick Up', 'Pengantaran'],

    'area' => [
        'Sedati, Sidoarjo',
        'Waru, Sidoarjo',
        'Sidoarjo Kota',
        'Rungkut, Surabaya',
        'Wonokromo, Surabaya',
    ],

    'volume_kerja_sama' => [
        '50 - 200 kg/bulan',
        '200 - 500 kg/bulan',
        '> 500 kg/bulan',
    ],

    // Pesanan yang diam lebih lama dari ini (menit) dimajukan otomatis oleh jadwal
    'auto_update_menit' => 30,

    // Isi awal halaman website (bisa diubah admin di menu Kelola Website)
    'pengaturan' => [
        'banner' => 'Gratis jemput untuk setoran minimal 20 kg area Sidoarjo & Surabaya!',
        'alamat' => 'Jl. Raya Sedati Agung, Kec. Sedati, Kabupaten Sidoarjo, Jawa Timur',
        'jam'    => 'Senin - Sabtu: 08.00 - 17.00 WIB',
        'kontak' => 'WA: 0812-3456-7890 | Email: halo@kertasku.id',
    ],

    // Harga awal per kg
    'harga_awal' => [
        'Kardus'             => 2200,
        'Kertas HVS / Arsip' => 3500,
        'Koran Bekas'        => 2800,
        'Duplek / Kemasan'   => 1200,
        'Kertas Campur'      => 1800,
    ],
];
