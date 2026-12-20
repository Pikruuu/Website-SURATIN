<?php

return [
    'kelurahan' => 'Kelurahan Sukamaju',
    'kecamatan' => 'Kecamatan Cimahi Selatan',
    'kota' => 'Kota Cimahi',
    'alamat' => 'Jl. Merdeka No. 1, Kode Pos 40511',
    'telepon' => '(022) 1234567',
    'email' => 'kel.sukamaju@cimahikota.go.id',
    'kode_kelurahan' => 'KEL-SKM',
    'retensi_tahun' => 10,
    'default_reset_password' => 'kelurahan123',
    'demo_mode' => (bool) env('APP_DEMO_MODE', true),
    'demo_accounts' => [
        '3201010101010001' => [
            'role' => 'warga',
            'label' => 'Warga',
            'name' => 'Budi Santoso',
            'icon' => 'bi-person',
        ],
        '3201010101010002' => [
            'role' => 'petugas',
            'label' => 'Petugas',
            'name' => 'Siti Aminah',
            'icon' => 'bi-clipboard-check',
        ],
        '3201010101010003' => [
            'role' => 'kades',
            'label' => 'Kepala Desa',
            'name' => 'H. Ahmad Wijaya',
            'icon' => 'bi-shield-check',
        ],
        '3201010101010004' => [
            'role' => 'admin',
            'label' => 'Admin',
            'name' => 'Rina Kartika',
            'icon' => 'bi-hdd-stack',
        ],
    ],
];
