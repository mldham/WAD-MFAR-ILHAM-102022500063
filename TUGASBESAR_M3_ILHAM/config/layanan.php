<?php

// Satu-satunya tempat daftar layanan dan harga.
// Sebelumnya harga ditulis tiga kali: data-harga di HTML, variabel di order.php, dan teks "Rp7.000 / kg".
return [
    'daftar' => [
        ['id' => 'kiloan',   'nama' => 'Laundry Kiloan',  'harga' => 7000,  'satuan' => 'kg',     'gambar' => 'Kiloan.png',  'lebar' => 120, 'deskripsi' => 'Cocok buat sehari-hari.'],
        ['id' => 'express',  'nama' => 'Laundry Express', 'harga' => 12000, 'satuan' => 'kg',     'gambar' => 'express.png', 'lebar' => 75,  'deskripsi' => 'Selesai 3 jam aje.'],
        ['id' => 'sepatu',   'nama' => 'Laundry Sepatu',  'harga' => 15000, 'satuan' => 'pasang', 'gambar' => 'sepatu.png',  'lebar' => 120, 'deskripsi' => 'Membersihkan sepatu kotor Anda.'],
        ['id' => 'selimut',  'nama' => 'Laundry Selimut', 'harga' => 20000, 'satuan' => 'pcs',    'gambar' => 'selimut.png', 'lebar' => 120, 'deskripsi' => 'ini Khusus buat selimut dan bed cover aja ye.'],
    ],

    // Aturan ongkir dari order.php: alamat mengandung "bojongsoang" gratis, selain itu Rp2.000.
    'ongkir' => 2000,
    'area_gratis_ongkir' => 'bojongsoang',
];
