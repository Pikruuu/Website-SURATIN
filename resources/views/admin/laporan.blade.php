<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Laporan Surat — SURATIN</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" />

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />

  <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/dashboard-admin.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/management.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/unified-sidebar.css') }}" />
</head>
<body class="page-management page-laporan has-sr-sidebar">

  @include('components.sidebar-admin', ['active' => 'laporan', 'menungguCount' => $menungguCount])

  <div class="app-main">
    <header class="app-header">
      <div class="header-title-row">
        <div>
          <h1 class="page-title">Laporan Surat</h1>
          <p class="page-subtitle">Rekapitulasi pengajuan surat, statistik, dan ekspor laporan PDF/Excel.</p>
        </div>
      </div>
    </header>

    <main class="app-content">
      @include('partials.flash')

      <section class="card-mcp">
        <div class="card-mcp-head">
          <div>
            <h3 class="card-mcp-title"><i class="bi bi-funnel me-1"></i> Filter Laporan</h3>
            <p class="card-mcp-sub">Tentukan periode, jenis surat, dan status pengajuan.</p>
          </div>
          <div class="page-actions">
            <a href="{{ route('admin.laporan.csv') }}" class="btn btn-outline-secondary btn-sm rounded-pill" id="btnExcel">
              <i class="bi bi-download"></i> Ekspor Excel
            </a>
            <a href="#" class="btn btn-primary btn-sm rounded-pill" id="btnPdf">
              <i class="bi bi-printer"></i> Cetak PDF
            </a>
          </div>
        </div>

        <form id="filterForm">
          <div class="filter-grid">
            <div class="filter-field">
              <label for="mulai">Tanggal Mulai</label>
              <input type="date" id="mulai" class="form-control" value="{{ $defaultStart }}" />
            </div>
            <div class="filter-field">
              <label for="akhir">Tanggal Akhir</label>
              <input type="date" id="akhir" class="form-control" value="{{ $defaultEnd }}" />
            </div>
            <div class="filter-field">
              <label for="jenis">Jenis Surat</label>
              <select id="jenis" class="form-select">
                <option value="semua">Semua jenis</option>
                @foreach ($jenisList as $j)
                  <option value="{{ $j->nama }}">{{ $j->nama }}</option>
                @endforeach
              </select>
            </div>
            <div class="filter-field">
              <label for="status">Status</label>
              <select id="status" class="form-select">
                <option value="semua">Semua status</option>
                <option value="menunggu">Menunggu Verifikasi</option>
                <option value="diteruskan">Diteruskan ke Kades</option>
                <option value="disetujui">Disetujui Kades</option>
                <option value="selesai">Surat Selesai</option>
                <option value="ditolak">Ditolak / Revisi</option>
              </select>
            </div>
          </div>

          <div class="filter-actions">
            <div class="page-actions">
              <button type="submit" class="btn btn-primary btn-sm rounded-pill">
                <i class="bi bi-funnel"></i> Terapkan Filter
              </button>
              <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" id="btnReset">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
              </button>
            </div>
            <span class="info-pill" id="infoPeriode">Memuat periode…</span>
          </div>
        </form>
      </section>

      <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="stat-card">
            <p class="stat-value" id="statTotal">0</p>
            <p class="stat-label">Total Pengajuan</p>
            <p class="stat-caption">Periode terpilih</p>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="stat-card">
            <p class="stat-value" id="statSelesai">0</p>
            <p class="stat-label">Surat Terbit</p>
            <p class="stat-caption" id="tagSelesai">0% selesai</p>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="stat-card stat-card-red">
            <p class="stat-value" id="statTolak">0</p>
            <p class="stat-label">Ditolak</p>
            <p class="stat-caption" id="tagTolak">0%</p>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="stat-card stat-card-orange">
            <p class="stat-value" id="statProses">0</p>
            <p class="stat-label">Dalam Proses</p>
            <p class="stat-caption">Menunggu verifikasi &amp; persetujuan</p>
          </div>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-12 col-lg-8">
          <div class="card-mcp">
            <div class="card-mcp-head">
              <div>
                <h3 class="card-mcp-title">Tren Pengajuan</h3>
                <p class="card-mcp-sub">Distribusi pengajuan per bulan pada periode terpilih.</p>
              </div>
            </div>
            <div class="bar-chart-area">
              <div class="bar-y-axis" id="lapYAxis"></div>
              <div class="bar-chart" id="lapBarChart"></div>
            </div>
            <div class="bar-chart-legend">
              <div class="d-flex gap-3">
                <span class="legend-item"><span class="legend-dot bg-green"></span> Diterima</span>
                <span class="legend-item"><span class="legend-dot bg-red"></span> Ditolak</span>
              </div>
              <span class="legend-total">Total periode: <strong id="lapTotalBulan">0</strong> pengajuan · Ditolak: <strong id="lapTotalTolak">0</strong></span>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-4">
          <div class="card-mcp">
            <div class="card-mcp-head">
              <div>
                <h3 class="card-mcp-title">Distribusi Status</h3>
                <p class="card-mcp-sub">Komposisi pengajuan periode ini.</p>
              </div>
            </div>
            <div class="donut-wrap" id="lapDonut"></div>
            <div class="donut-legend" id="lapDonutLegend"></div>
          </div>
        </div>
      </div>

      <section class="card-mcp p-0 overflow-hidden">
        <div class="card-mcp-head p-3 pb-0 mb-3">
          <div>
            <h3 class="card-mcp-title">Rekapitulasi per Jenis Surat</h3>
            <p class="card-mcp-sub">Jumlah pengajuan, surat terbit, dan tingkat penyelesaian.</p>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table-mcp">
            <thead>
              <tr>
                <th>Jenis Surat</th>
                <th>Total</th>
                <th>Terbit</th>
                <th>Ditolak</th>
                <th style="min-width:180px">Tingkat Penyelesaian</th>
              </tr>
            </thead>
            <tbody id="tabelRekap"></tbody>
          </table>
        </div>
      </section>

      <section class="card-mcp p-0 overflow-hidden">
        <div class="card-mcp-head p-3 pb-0 mb-3">
          <div>
            <h3 class="card-mcp-title">Rincian Pengajuan</h3>
            <p class="card-mcp-sub" id="infoRincian">Menampilkan 0 pengajuan terbaru.</p>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table-mcp">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Pemohon</th>
                <th>Jenis Surat</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Nomor Surat</th>
              </tr>
            </thead>
            <tbody id="tabelRincian"></tbody>
          </table>
        </div>
      </section>
    </main>

    <footer class="app-footer">
      <p>© 2026 SURATIN · {{ config('suratin.kelurahan') }}</p>
      <p class="text-muted small">Terhubung ke basis data Laravel</p>
    </footer>
  </div>

  <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastContainer"></div>

  <script>
    window.SURATIN_LAPORAN_DATA = @json($allSurat);
    window.SURATIN_LAPORAN_META = {
      defaultStart: @json($defaultStart),
      defaultEnd: @json($defaultEnd),
      csvUrl: @json(route('admin.laporan.csv')),
    };
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/js/laporan-surat.js') }}"></script>
</body>
</html>
