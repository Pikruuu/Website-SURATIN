@php
    $map = [
        'dashboard' => 'petugas-dashboard',
        'verifikasi' => 'verifikasi',
        'arsip' => 'arsip',
        'profil' => 'profil',
    ];
    $mappedActive = $map[$active ?? 'dashboard'] ?? ($active ?? 'petugas-dashboard');
@endphp
@include('components.sidebar', ['active' => $mappedActive])
