@php
    $authUser = auth()->user();
    $badgeMenunggu = \App\Models\PengajuanSurat::where('status', \App\Models\PengajuanSurat::STATUS_MENUNGGU)->count();
    $active = $active ?? 'dashboard';
@endphp
<style>
  .inline-sidebar {
    position: fixed;
    inset: 0 auto 0 0;
    width: var(--sidebar-w);
    height: 100vh;
    background: #fff;
    border-right: 1px solid var(--line);
    display: flex;
    flex-direction: column;
    padding: 18px 14px 14px;
    overflow-y: auto;
    z-index: 1040;
  }
  .inline-sidebar .brand {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 4px 8px 20px;
  }
  .inline-sidebar .brand-name {
    font-weight: 800;
    font-size: 19px;
    letter-spacing: .01em;
    line-height: 1;
    color: var(--ink);
  }
  .inline-sidebar .brand-sub {
    font-size: 8px;
    letter-spacing: .17em;
    color: var(--muted-2);
    font-weight: 700;
    margin-top: 5px;
  }
  .inline-sidebar .nav-label {
    font-size: 9.5px;
    letter-spacing: .16em;
    text-transform: uppercase;
    color: var(--muted-2);
    font-weight: 700;
    padding: 6px 10px 9px;
  }
  .inline-sidebar .side-nav {
    display: flex;
    flex-direction: column;
    gap: 3px;
  }
  .inline-sidebar .side-link {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 12px;
    border-radius: 10px;
    color: #33473d;
    font-weight: 600;
    font-size: 13px;
    position: relative;
    transition: background .15s ease, color .15s ease;
    text-decoration: none;
  }
  .inline-sidebar .side-link > i {
    font-size: 16px;
    color: #7d8d85;
  }
  .inline-sidebar .side-link:hover,
  .inline-sidebar .side-link.active {
    background: var(--green-50);
    color: var(--brand-deep);
  }
  .inline-sidebar .side-link.active {
    font-weight: 700;
  }
  .inline-sidebar .side-link.active > i,
  .inline-sidebar .side-link:hover > i {
    color: var(--brand);
  }
  .inline-sidebar .side-link.active::before {
    content: "";
    position: absolute;
    left: -14px;
    top: 8px;
    bottom: 8px;
    width: 4px;
    border-radius: 0 4px 4px 0;
    background: var(--brand);
  }
  .inline-sidebar .badge-count {
    margin-left: auto;
    background: #f0f4f1;
    color: #5b6b62;
    font-size: 10.5px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
  }
  .inline-sidebar .side-link.active .badge-count {
    background: #fbe6c9;
    color: #b26a06;
  }
  .inline-sidebar .side-foot {
    margin-top: auto;
    padding-top: 18px;
  }
  .inline-sidebar .side-status {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 10.5px;
    color: var(--muted);
    padding: 0 6px 9px;
    font-weight: 500;
  }
  .inline-sidebar .dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #16b981;
    box-shadow: 0 0 0 3px rgba(22, 185, 129, .15);
  }
  .inline-sidebar .side-user {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: #fbfdfc;
  }
  .inline-sidebar .su-info { min-width: 0; }
  .inline-sidebar .su-name { font-size: 12.5px; font-weight: 700; line-height: 1.2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .inline-sidebar .su-nik { font-size: 10px; color: var(--muted-2); margin-top: 1px; }
  .inline-sidebar .su-out {
    margin-left: auto;
    border: 0;
    background: transparent;
    color: #9aa8a0;
    font-size: 15px;
    padding: 4px;
    border-radius: 8px;
    cursor: pointer;
  }
  .inline-sidebar .su-out:hover { color: var(--brand-dark); background: var(--green-50); }
  @media (max-width: 991.98px) {
    .inline-sidebar { transform: translateX(-100%); transition: transform .22s ease; }
    .menu-toggle:checked ~ .inline-sidebar { transform: translateX(0); }
    .app-main { margin-left: 0; }
  }
</style>
<aside class="inline-sidebar">
  <div class="brand">
    <div>
      <div class="brand-name">SURATIN</div>
      <div class="brand-sub">SISTEM URUSAN ADMINISTRASI TERINTEGRASI</div>
    </div>
  </div>

  <div class="nav-label">MENU PETUGAS</div>

  <nav class="side-nav">
    <a class="side-link {{ $active === 'dashboard' ? 'active' : '' }}" href="{{ route('petugas.dashboard') }}">
      <i class="bi bi-grid"></i><span>Dashboard Petugas</span>
    </a>
    <a class="side-link {{ $active === 'verifikasi' ? 'active' : '' }}" href="{{ route('petugas.antrean') }}">
      <i class="bi bi-clipboard-check"></i><span>Verifikasi Surat</span>
      <span class="badge-count">{{ $badgeMenunggu }}</span>
    </a>
    <a class="side-link {{ $active === 'arsip' ? 'active' : '' }}" href="{{ route('arsip.index') }}">
      <i class="bi bi-archive"></i><span>Arsip Surat</span>
    </a>
    <a class="side-link {{ $active === 'profil' ? 'active' : '' }}" href="{{ route('profil.index') }}">
      <i class="bi bi-person"></i><span>Profil Saya</span>
    </a>
  </nav>

  @if ($authUser->hasRole('kades', 'admin'))
    <div class="nav-label mt-3">AKSES LAIN</div>
    <nav class="side-nav">
      <a class="side-link" href="{{ route('kades.approval') }}">
        <i class="bi bi-shield-check"></i><span>Approval Kades</span>
      </a>
      @if ($authUser->hasRole('admin'))
        <a class="side-link" href="{{ route('admin.dashboard') }}">
          <i class="bi bi-speedometer2"></i><span>Dashboard Admin</span>
        </a>
      @endif
    </nav>
  @endif

  <div class="side-foot">
    <div class="side-status">
      <span class="dot"></span>
      <span>{{ $authUser->role_label }} · {{ config('suratin.kelurahan') }}</span>
    </div>
    <div class="side-user">
      <span class="avatar">{{ $authUser->initials }}</span>
      <div class="su-info">
        <div class="su-name">{{ $authUser->name }}</div>
        <div class="su-nik">NIK {{ $authUser->nik ?? '-' }}</div>
      </div>
      <form method="POST" action="{{ route('logout') }}" class="ms-auto mb-0">
        @csrf
        <button type="submit" class="su-out" title="Keluar" aria-label="Keluar">
          <i class="bi bi-box-arrow-right"></i>
        </button>
      </form>
    </div>
  </div>
</aside>
