@php
    $map = [
        'dashboard' => 'admin-dashboard',
        'verifikasi' => 'verifikasi',
        'arsip' => 'arsip',
        'pengguna' => 'pengguna',
        'laporan' => 'laporan',
        'profil' => 'profil',
    ];
    $mappedActive = $map[$active ?? 'dashboard'] ?? ($active ?? 'admin-dashboard');
@endphp
@include('components.sidebar', ['active' => $mappedActive, 'menungguCount' => $menungguCount ?? null])
