<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#eff6f2">
  <title>Approval Surat | SURATIN</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/approval-surat.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/unified-sidebar.css') }}">
</head>
<body class="has-sr-sidebar">
  @include('components.sidebar-kades', ['active' => 'approval', 'waitingCount' => $counts['waiting']])

  <main class="app">
    <header class="topbar">
      <button class="icon-button mobile-menu" type="button" id="menuToggle" aria-label="Buka menu"><i class="bi bi-list"></i></button>
      <div class="page-heading">
        <p class="breadcrumb">SURATIN <span>/</span> Approval Surat</p>
        <h1>Approval Surat</h1>
        <p>Berikan persetujuan final dan tanda tangan digital untuk pengajuan surat.</p>
      </div>
      <div class="top-actions">
        <button class="icon-button" type="button" id="themeToggle" aria-label="Ganti tema"><i class="bi bi-moon"></i></button>
        <a href="{{ route('profil.index') }}" class="top-user text-decoration-none text-dark">
          <span class="avatar">{{ auth()->user()->initials }}</span>
          <span><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role_label }}</small></span>
        </a>
      </div>
    </header>

    <div class="workspace">
      <div class="content">
        @if (session('success'))
          <div style="background:#e6f8ef; border:1px solid #b8ebd0; color:#065f46; padding:12px 16px; border-radius:12px; margin-bottom:14px; font-size:0.86rem;">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
          </div>
        @endif
        @if (session('error'))
          <div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 16px; border-radius:12px; margin-bottom:14px; font-size:0.86rem;">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
          </div>
        @endif

        <div class="toolbar-row">
          <span></span>
          <div style="display:flex; gap:8px;">
            <a href="{{ route('petugas.dashboard') }}" class="button button-outline"><i class="bi bi-clipboard-check"></i> Dashboard Petugas</a>
            <a href="{{ route('admin.dashboard') }}" class="button button-outline"><i class="bi bi-grid"></i> Dashboard Kades</a>
          </div>
        </div>

        <section class="stats-grid" aria-label="Ringkasan pengajuan">
          <article class="stat-card">
            <div class="stat-top"><span class="stat-icon amber"><i class="bi bi-shield-check"></i></span><span class="pill amber-pill">Perlu keputusan</span></div>
            <strong class="stat-number">{{ $counts['waiting'] }}</strong><span class="stat-label">Menunggu Persetujuan</span>
          </article>
          <article class="stat-card">
            <div class="stat-top"><span class="stat-icon teal"><i class="bi bi-check-circle"></i></span><span class="pill teal-pill">Disahkan</span></div>
            <strong class="stat-number">{{ $approvedTotal }}</strong><span class="stat-label">Disetujui</span>
          </article>
          <article class="stat-card">
            <div class="stat-top"><span class="stat-icon red"><i class="bi bi-x-circle"></i></span><span class="pill amber-pill">Dikembalikan</span></div>
            <strong class="stat-number">{{ $counts['rejected'] }}</strong><span class="stat-label">Ditolak</span>
          </article>
          <article class="stat-card">
            <div class="stat-top"><span class="stat-icon green"><i class="bi bi-file-earmark-text"></i></span><span class="pill teal-pill">Keseluruhan</span></div>
            <strong class="stat-number">{{ $counts['total'] }}</strong><span class="stat-label">Total Pengajuan</span>
          </article>
        </section>

        <section class="panel approval-panel">
          <div class="panel-heading">
            <div>
              <h2>Approval Pengajuan Surat</h2>
              <p>Tinjau berkas yang telah diverifikasi petugas, berikan keputusan dan tanda tangan digital</p>
            </div>
            <span class="pill amber-pill"><i class="bi bi-clock-history"></i> {{ $counts['waiting'] }} menunggu</span>
          </div>
          <div class="filter-row">
            <label class="search-box"><i class="bi bi-search"></i><input id="searchInput" type="search" placeholder="Cari kode, nama pemohon..." autocomplete="off"></label>
            <div class="filter-list" role="group" aria-label="Filter status">
              <button class="filter-button selected" type="button" data-filter="all">Semua</button>
              <button class="filter-button" type="button" data-filter="waiting">Menunggu <span>{{ $counts['waiting'] }}</span></button>
              <button class="filter-button" type="button" data-filter="approved">Disetujui</button>
              <button class="filter-button" type="button" data-filter="completed">Selesai</button>
              <button class="filter-button" type="button" data-filter="rejected">Ditolak</button>
            </div>
          </div>
          <div class="table-wrap">
            <table class="approval-table">
              <thead><tr><th>JENIS SURAT</th><th>PEMOHON</th><th>TANGGAL</th><th>STATUS</th><th class="action-column">AKSI</th></tr></thead>
              <tbody id="approvalRows"></tbody>
            </table>
            <div class="empty-state" id="emptyState" hidden><i class="bi bi-search"></i><strong>Pengajuan tidak ditemukan</strong><span>Coba ubah kata kunci atau filter status.</span></div>
          </div>
          <div class="table-foot"><span id="resultCount">Menampilkan {{ $counts['total'] }} pengajuan</span><span>Persetujuan memerlukan tanda tangan digital</span></div>
        </section>

        <section class="panel workflow-panel">
          <div class="panel-heading">
            <div><h2>Alur Persetujuan</h2><p>Proses pengesahan oleh Kepala Desa</p></div>
          </div>
          <ol class="workflow">
            <li class="complete"><span class="step-icon"><i class="bi bi-check-lg"></i></span><strong>Berkas Diverifikasi</strong><small>Petugas menyatakan lengkap</small></li>
            <li class="current"><span class="step-icon"><i class="bi bi-shield-check"></i></span><strong>Persetujuan Kades</strong><small>Keputusan &amp; e-signature</small></li>
            <li><span class="step-icon"><i class="bi bi-file-earmark-check"></i></span><strong>Penerbitan Surat</strong><small>Petugas menerbitkan dokumen</small></li>
            <li><span class="step-icon"><i class="bi bi-check-circle"></i></span><strong>Surat Selesai</strong><small>Warga dapat mengunduh</small></li>
          </ol>
        </section>
        <footer class="footer"><span>© 2026 SURATIN · {{ config('suratin.kelurahan') }}</span><span>Terhubung ke basis data Laravel</span></footer>
      </div>
    </div>
  </main>
  <div class="sidebar-scrim" id="sidebarScrim"></div>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <script>
    window.SURATIN_APPROVALS = @json($payload);
  </script>
  <script src="{{ asset('assets/js/approval.js') }}" defer></script>
</body>
</html>
