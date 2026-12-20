@php
    $map = [
        'dashboard' => 'admin-dashboard',
        'approval' => 'approval',
        'arsip' => 'arsip',
        'profil' => 'profil',
    ];
    $mappedActive = $map[$active ?? 'approval'] ?? ($active ?? 'approval');
@endphp
@include('components.sidebar', ['active' => $mappedActive, 'waitingCount' => $waitingCount ?? null])
