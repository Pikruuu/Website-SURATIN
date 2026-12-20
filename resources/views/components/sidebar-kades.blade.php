@php
    $authUser = auth()->user();
    $badgeApproval = $waitingCount ?? \App\Models\PengajuanSurat::where('status', \App\Models\PengajuanSurat::STATUS_DITERUSKAN)->count();
    $active = $active ?? 'approval';
@endphp
<aside class="sidebar" id="sidebar">
  <a class="brand" href="{{ route('kades.approval') }}">
    <span><strong>SURATIN</strong><small>SISTEM URUSAN ADMINISTRASI TERINTEGRASI</small></span>
  </a>
  <nav class="side-nav" aria-label="Navigasi utama">
    <span class="nav-caption">KEPALA DESA</span>
    <a class="nav-link {{ $active === 'dashboard' ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
      <i class="bi bi-grid"></i>Dashboard Kades
    </a>
    <a class="nav-link {{ $active === 'approval' ? 'active' : '' }}" href="{{ route('kades.approval') }}" @if($active === 'approval') aria-current="page" @endif>
      <i class="bi bi-shield-check"></i>Approval Surat<span class="nav-count">{{ $badgeApproval }}</span>
    </a>
    <a class="nav-link" href="{{ route('petugas.dashboard') }}">
      <i class="bi bi-clipboard-check"></i>Dashboard Petugas
    </a>
    <a class="nav-link {{ $active === 'arsip' ? 'active' : '' }}" href="{{ route('arsip.index') }}">
      <i class="bi bi-archive"></i>Arsip Surat
    </a>
    <a class="nav-link" href="{{ route('admin.laporan') }}">
      <i class="bi bi-bar-chart-line"></i>Laporan Surat
    </a>
    <a class="nav-link {{ $active === 'profil' ? 'active' : '' }}" href="{{ route('profil.index') }}">
      <i class="bi bi-person"></i>Profil Saya
    </a>
  </nav>
  <div class="sidebar-bottom">
    <p class="online"><span></span>{{ $authUser->role_label }} · {{ config('suratin.kelurahan') }}</p>
    <div class="profile-card">
      <span class="avatar">{{ $authUser->initials }}</span>
      <span class="profile-copy"><strong>{{ $authUser->name }}</strong><small>NIK {{ $authUser->nik ?? '-' }}</small></span>
      <form method="POST" action="{{ route('logout') }}" class="ms-auto mb-0">
        @csrf
        <button type="submit" class="icon-button logout border-0" aria-label="Keluar" title="Keluar">
          <i class="bi bi-box-arrow-right"></i>
        </button>
      </form>
    </div>
  </div>
</aside>
