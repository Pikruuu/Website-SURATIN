<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin — SURATIN</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" />

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />

  <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/dashboard-admin.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/unified-sidebar.css') }}" />
</head>
<body class="has-sr-sidebar">

  @include('components.sidebar-admin', ['active' => 'dashboard', 'menungguCount' => $menungguCount])

  <div class="app-main">
    <header class="app-header">
      <div class="header-title-row">
        <div>
          <h1 class="page-title">Dashboard {{ auth()->user()->role === 'kades' ? 'Kepala Desa' : 'Admin' }}</h1>
          <p class="page-subtitle">Overview global aktivitas sistem, metrik antrean, dan statistik surat.</p>
        </div>
      </div>
    </header>

    <main class="app-content">
      @include('partials.flash')

      <div class="row g-2 mb-3" id="dashStats"></div>

      <div class="row g-2">
        <div class="col-12 col-lg-8">
          <div class="card-mcp">
            <div class="card-mcp-head">
              <div>
                <h3 class="card-mcp-title">Statistik Surat Bulanan</h3>
                <p class="card-mcp-sub">Jumlah pengajuan masuk 6 bulan terakhir.</p>
              </div>
              <a href="{{ route('admin.laporan') }}" class="btn btn-sm btn-outline-primary rounded-pill">Laporan lengkap →</a>
            </div>
            <div class="bar-chart-area">
              <div class="bar-y-axis" id="barYAxis"></div>
              <div class="bar-chart" id="barChart"></div>
            </div>
            <div class="bar-chart-legend">
              <div class="d-flex gap-3">
                <span class="legend-item"><span class="legend-dot bg-green"></span> Diterima</span>
                <span class="legend-item"><span class="legend-dot bg-red"></span> Ditolak</span>
              </div>
              <span class="legend-total">Total 6 bulan: <strong id="total6Bulan">—</strong> pengajuan · Ditolak: <strong id="totalDitolak">—</strong></span>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-4">
          <div class="card-mcp">
            <div class="card-mcp-head">
              <div>
                <h3 class="card-mcp-title">Distribusi Status</h3>
                <p class="card-mcp-sub">Komposisi seluruh pengajuan.</p>
              </div>
            </div>
            <div class="donut-wrap" id="donutChart"></div>
            <div class="donut-legend" id="donutLegend"></div>
          </div>
        </div>
      </div>

      <div class="row g-2 mt-1">
        <div class="col-12">
          <div class="card-mcp">
            <div class="card-mcp-head">
              <div>
                <h3 class="card-mcp-title">Aktivitas Sistem Terbaru</h3>
                <p class="card-mcp-sub">Log audit real-time dari basis data.</p>
              </div>
            </div>
            <div id="activityLog"></div>
          </div>
        </div>
      </div>
    </main>

    <footer class="app-footer">
      <p>© 2026 SURATIN · {{ config('suratin.kelurahan') }}</p>
      <p class="text-muted small">Terhubung ke basis data Laravel</p>
    </footer>
  </div>

  <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastContainer"></div>

  <script>
    window.SURATIN_ADMIN_DATA = @json($dashboardData);
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/js/dashboard-admin.js') }}"></script>
</body>
</html>
