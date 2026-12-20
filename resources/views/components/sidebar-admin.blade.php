@php
    $authUser = auth()->user();
    $badgeMenunggu = $menungguCount ?? \App\Models\PengajuanSurat::where('status', \App\Models\PengajuanSurat::STATUS_MENUNGGU)->count();
    $active = $active ?? 'dashboard';
@endphp
<header class="app-topbar">
  <div class="topbar-left">
    <button type="button" class="btn-hamburger" id="btnOpenDrawer" aria-label="Buka menu">
      <i class="bi bi-list"></i>
    </button>
    <div class="topbar-brand">
      <span class="topbar-brand-name">SURATIN</span>
    </div>
  </div>
  <div class="topbar-right">
    <a href="{{ route('profil.index') }}" class="user-chip text-decoration-none text-dark">
      <span class="user-avatar sm">{{ $authUser->initials }}</span>
      <div>
        <p class="user-chip-name">{{ $authUser->name }}</p>
        <p class="user-chip-role">{{ $authUser->role_label }}</p>
      </div>
    </a>
  </div>
</header>

<aside class="app-drawer" id="sidebar">
  <div class="sidebar-indicator"></div>

  <div class="sidebar-brand">
    <div>
      <p class="brand-title">SURATIN</p>
      <p class="brand-subtitle">SISTEM URUSAN ADMINISTRASI TERINTEGRASI</p>
    </div>
  </div>

  <nav class="sidebar-nav">
    <p class="nav-section">ADMINISTRASI</p>
    <ul class="nav-list">
      <li>
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ $active === 'dashboard' ? 'active' : '' }}">
          <i class="bi bi-grid-3x3-gap"></i>
          <span>Dashboard {{ $authUser->role === 'kades' ? 'Kades' : 'Admin' }}</span>
        </a>
      </li>
      <li>
        <a href="{{ route('petugas.antrean') }}" class="nav-item {{ $active === 'verifikasi' ? 'active' : '' }}">
          <i class="bi bi-clipboard-check"></i>
          <span>Antrean &amp; Verifikasi</span>
          <span class="nav-badge">{{ $badgeMenunggu }}</span>
        </a>
      </li>
      <li>
        <a href="{{ route('arsip.index') }}" class="nav-item {{ $active === 'arsip' ? 'active' : '' }}">
          <i class="bi bi-archive"></i>
          <span>Arsip Surat</span>
        </a>
      </li>
    </ul>

    <p class="nav-section">MANAJEMEN</p>
    <ul class="nav-list">
      @if ($authUser->hasRole('admin'))
        <li>
          <a href="{{ route('admin.pengguna') }}" class="nav-item {{ $active === 'pengguna' ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Manajemen Pengguna</span>
          </a>
        </li>
      @endif
      <li>
        <a href="{{ route('admin.laporan') }}" class="nav-item {{ $active === 'laporan' ? 'active' : '' }}">
          <i class="bi bi-bar-chart-line"></i>
          <span>Laporan Surat</span>
        </a>
      </li>
      <li>
        <a href="{{ route('profil.index') }}" class="nav-item {{ $active === 'profil' ? 'active' : '' }}">
          <i class="bi bi-person"></i>
          <span>Profil Saya</span>
        </a>
      </li>
    </ul>

    <p class="nav-section">AKSES LAIN</p>
    <ul class="nav-list">
      @if ($authUser->hasRole('admin'))
        <li><a href="{{ route('warga.dashboard') }}" class="nav-item"><i class="bi bi-house"></i><span>Portal Warga</span></a></li>
      @endif
      <li><a href="{{ route('petugas.dashboard') }}" class="nav-item"><i class="bi bi-clipboard-check"></i><span>Dashboard Petugas</span></a></li>
      @if ($authUser->hasRole('kades', 'admin'))
        <li><a href="{{ route('kades.approval') }}" class="nav-item"><i class="bi bi-shield-check"></i><span>Approval Kades</span></a></li>
      @endif
    </ul>
  </nav>

  <div class="sidebar-footer">
    <div class="status-line">
      <span class="status-dot"></span>
      {{ $authUser->role_label }} · {{ config('suratin.kelurahan') }}
    </div>
    <div class="user-card">
      <span class="user-avatar">{{ $authUser->initials }}</span>
      <div class="user-info">
        <p class="user-name">{{ $authUser->name }}</p>
        <p class="user-nik">NIK {{ $authUser->nik ?? '-' }}</p>
      </div>
      <form method="POST" action="{{ route('logout') }}" class="ms-auto mb-0">
        @csrf
        <button type="submit" class="btn-icon text-danger border-0 bg-transparent" aria-label="Keluar" title="Keluar">
          <i class="bi bi-box-arrow-right"></i>
        </button>
      </form>
    </div>
  </div>
</aside>

<div class="drawer-backdrop" id="drawerBackdrop"></div>
