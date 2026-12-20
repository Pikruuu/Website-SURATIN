@php
    $authUser = auth()->user();
    $active = $active ?? '';
    $badgeMenunggu = $menungguCount ?? \App\Models\PengajuanSurat::where('status', \App\Models\PengajuanSurat::STATUS_MENUNGGU)->count();
    $badgeApproval = $waitingCount ?? \App\Models\PengajuanSurat::where('status', \App\Models\PengajuanSurat::STATUS_DITERUSKAN)->count();
@endphp

<header class="sr-sb-mobilebar">
  <div class="sr-sb-mobile-left">
    <button type="button" class="sr-sb-burger" id="srSidebarToggle" aria-label="Buka menu navigasi">
      <i class="bi bi-list"></i>
    </button>
    <span class="sr-sb-mobile-title">SURATIN</span>
  </div>
  <a href="{{ route('profil.index') }}" class="sr-sb-avatar text-decoration-none" title="{{ $authUser->name }}">
    {{ $authUser->initials }}
  </a>
</header>

<aside class="sr-sb" id="srSidebar" aria-label="Navigasi utama">
  <a class="sr-sb-brand" href="{{ $authUser->dashboardRoute() }}">
    <span class="sr-sb-brand-mark"><i class="bi bi-envelope-paper-fill"></i></span>
    <div>
      <p class="sr-sb-brand-name">SURATIN</p>
      <p class="sr-sb-brand-sub">Sistem Urusan Administrasi Terintegrasi</p>
    </div>
  </a>

  <nav class="sr-sb-nav">
    @if ($authUser->role === \App\Models\User::ROLE_WARGA)
      <p class="sr-sb-section">Ruang Warga</p>
      <a href="{{ route('warga.dashboard') }}" class="sr-sb-link {{ $active === 'warga-dashboard' ? 'active' : '' }}">
        <i class="bi bi-grid"></i><span>Dashboard</span>
      </a>
      <a href="{{ route('warga.ajukan') }}" class="sr-sb-link {{ $active === 'warga-ajukan' ? 'active' : '' }}">
        <i class="bi bi-file-earmark-plus"></i><span>Ajukan Surat</span>
      </a>
      <a href="{{ route('warga.lacak') }}" class="sr-sb-link {{ $active === 'warga-lacak' ? 'active' : '' }}">
        <i class="bi bi-search"></i><span>Lacak Surat</span>
      </a>
    @elseif ($authUser->role === \App\Models\User::ROLE_PETUGAS)
      <p class="sr-sb-section">Menu Petugas</p>
      <a href="{{ route('petugas.dashboard') }}" class="sr-sb-link {{ $active === 'petugas-dashboard' ? 'active' : '' }}">
        <i class="bi bi-grid"></i><span>Dashboard Petugas</span>
      </a>
      <a href="{{ route('petugas.antrean') }}" class="sr-sb-link {{ $active === 'verifikasi' ? 'active' : '' }}">
        <i class="bi bi-clipboard-check"></i><span>Verifikasi Surat</span>
        <span class="sr-sb-badge {{ $badgeMenunggu > 0 ? 'is-warn' : '' }}">{{ $badgeMenunggu }}</span>
      </a>
      <a href="{{ route('arsip.index') }}" class="sr-sb-link {{ $active === 'arsip' ? 'active' : '' }}">
        <i class="bi bi-archive"></i><span>Arsip Surat</span>
      </a>
    @elseif ($authUser->role === \App\Models\User::ROLE_KADES)
      <p class="sr-sb-section">Kepala Desa</p>
      <a href="{{ route('admin.dashboard') }}" class="sr-sb-link {{ $active === 'admin-dashboard' ? 'active' : '' }}">
        <i class="bi bi-grid"></i><span>Dashboard Kades</span>
      </a>
      <a href="{{ route('kades.approval') }}" class="sr-sb-link {{ $active === 'approval' ? 'active' : '' }}">
        <i class="bi bi-shield-check"></i><span>Approval Surat</span>
        <span class="sr-sb-badge {{ $badgeApproval > 0 ? 'is-warn' : '' }}">{{ $badgeApproval }}</span>
      </a>
      <a href="{{ route('petugas.dashboard') }}" class="sr-sb-link {{ $active === 'petugas-dashboard' ? 'active' : '' }}">
        <i class="bi bi-clipboard-check"></i><span>Dashboard Petugas</span>
      </a>
      <a href="{{ route('petugas.antrean') }}" class="sr-sb-link {{ $active === 'verifikasi' ? 'active' : '' }}">
        <i class="bi bi-list-check"></i><span>Antrean Verifikasi</span>
        <span class="sr-sb-badge">{{ $badgeMenunggu }}</span>
      </a>
      <a href="{{ route('arsip.index') }}" class="sr-sb-link {{ $active === 'arsip' ? 'active' : '' }}">
        <i class="bi bi-archive"></i><span>Arsip Surat</span>
      </a>
      <a href="{{ route('admin.laporan') }}" class="sr-sb-link {{ $active === 'laporan' ? 'active' : '' }}">
        <i class="bi bi-bar-chart-line"></i><span>Laporan Surat</span>
      </a>
    @else
      <p class="sr-sb-section">Administrasi</p>
      <a href="{{ route('admin.dashboard') }}" class="sr-sb-link {{ $active === 'admin-dashboard' ? 'active' : '' }}">
        <i class="bi bi-grid-3x3-gap"></i><span>Dashboard Admin</span>
      </a>
      <a href="{{ route('petugas.antrean') }}" class="sr-sb-link {{ $active === 'verifikasi' ? 'active' : '' }}">
        <i class="bi bi-clipboard-check"></i><span>Antrean &amp; Verifikasi</span>
        <span class="sr-sb-badge {{ $badgeMenunggu > 0 ? 'is-warn' : '' }}">{{ $badgeMenunggu }}</span>
      </a>
      <a href="{{ route('kades.approval') }}" class="sr-sb-link {{ $active === 'approval' ? 'active' : '' }}">
        <i class="bi bi-shield-check"></i><span>Approval Kades</span>
        <span class="sr-sb-badge">{{ $badgeApproval }}</span>
      </a>
      <a href="{{ route('arsip.index') }}" class="sr-sb-link {{ $active === 'arsip' ? 'active' : '' }}">
        <i class="bi bi-archive"></i><span>Arsip Surat</span>
      </a>

      <p class="sr-sb-section">Manajemen</p>
      <a href="{{ route('admin.pengguna') }}" class="sr-sb-link {{ $active === 'pengguna' ? 'active' : '' }}">
        <i class="bi bi-people"></i><span>Manajemen Pengguna</span>
      </a>
      <a href="{{ route('admin.laporan') }}" class="sr-sb-link {{ $active === 'laporan' ? 'active' : '' }}">
        <i class="bi bi-bar-chart-line"></i><span>Laporan Surat</span>
      </a>

      <p class="sr-sb-section">Akses Lain</p>
      <a href="{{ route('warga.dashboard') }}" class="sr-sb-link {{ in_array($active, ['warga-dashboard', 'warga-ajukan', 'warga-lacak'], true) ? 'active' : '' }}">
        <i class="bi bi-house"></i><span>Portal Warga</span>
      </a>
      <a href="{{ route('petugas.dashboard') }}" class="sr-sb-link {{ $active === 'petugas-dashboard' ? 'active' : '' }}">
        <i class="bi bi-person-badge"></i><span>Dashboard Petugas</span>
      </a>
    @endif

    <p class="sr-sb-section">Akun</p>
    <a href="{{ route('profil.index') }}" class="sr-sb-link {{ $active === 'profil' ? 'active' : '' }}">
      <i class="bi bi-person"></i><span>Profil Saya</span>
    </a>
  </nav>

  <div class="sr-sb-foot">
    <div class="sr-sb-status">
      <span class="sr-sb-dot"></span>
      <span>{{ $authUser->role_label }} · {{ config('suratin.kelurahan') }}</span>
    </div>
    <div class="sr-sb-user">
      <span class="sr-sb-avatar">{{ $authUser->initials }}</span>
      <div class="sr-sb-uinfo">
        <div class="sr-sb-uname">{{ $authUser->name }}</div>
        <div class="sr-sb-unik">NIK {{ $authUser->nik ?? '-' }}</div>
      </div>
      <form method="POST" action="{{ route('logout') }}" class="m-0">
        @csrf
        <button type="submit" class="sr-sb-logout" title="Keluar" aria-label="Keluar">
          <i class="bi bi-box-arrow-right"></i>
        </button>
      </form>
    </div>
  </div>
</aside>

<div class="sr-sb-backdrop" id="srSidebarBackdrop"></div>

<script>
  (function () {
    const sb = document.getElementById('srSidebar');
    const toggle = document.getElementById('srSidebarToggle');
    const backdrop = document.getElementById('srSidebarBackdrop');
    if (!sb || !toggle || !backdrop) return;

    function openSb() {
      sb.classList.add('show');
      backdrop.classList.add('show');
    }
    function closeSb() {
      sb.classList.remove('show');
      backdrop.classList.remove('show');
    }

    toggle.addEventListener('click', function () {
      sb.classList.contains('show') ? closeSb() : openSb();
    });
    backdrop.addEventListener('click', closeSb);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeSb();
    });
  })();
</script>
