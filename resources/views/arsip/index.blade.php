<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Arsip Surat — SURATIN</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" />

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />

  <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/arsip-surat.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/unified-sidebar.css') }}" />
</head>
<body class="page-arsip has-sr-sidebar">

  @include('components.sidebar-admin', ['active' => 'arsip', 'menungguCount' => $menungguCount])

  <div class="app-main">
    <header class="app-header">
      <div class="header-title-row">
        <div>
          <h1 class="page-title">Arsip Surat</h1>
          <p class="page-subtitle">Cari, pratinjau, unduh, dan kelola surat terbit. Retensi otomatis {{ config('suratin.retensi_tahun', 10) }} tahun.</p>
        </div>
        @if ($kedaluwarsa > 0)
          <button type="button" class="btn btn-outline-danger btn-sm rounded-pill" id="btnClearExpired">
            <i class="bi bi-trash3"></i> Bersihkan {{ $kedaluwarsa }} Arsip Kedaluwarsa
          </button>
        @endif
      </div>
    </header>

    <main class="app-content">
      @include('partials.flash')

      <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="stat-card">
            <p class="stat-value" id="arsipTotal">{{ $totalArsip }}</p>
            <p class="stat-label">Total Surat Tersimpan</p>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="stat-card">
            <p class="stat-value">{{ $bulanIni }}</p>
            <p class="stat-label">Surat Terbit Bulan Ini</p>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="stat-card">
            <p class="stat-value" id="arsipExpired">{{ $mendekati }}</p>
            <p class="stat-label">Kedaluwarsa / Mendekati Retensi</p>
          </div>
        </div>
      </div>

      <div class="card-mcp p-0 overflow-hidden">
        <div class="arsip-filter">
          <div class="search-wrap">
            <i class="bi bi-search"></i>
            <input type="text" class="form-control" id="arsipSearch" placeholder="Cari nomor surat, pemohon, atau kode..." />
          </div>
          <select class="form-select form-select-arsip" id="arsipJenis">
            <option value="semua">Semua jenis surat</option>
            @foreach ($jenisList as $namaJenis)
              <option value="{{ $namaJenis }}">{{ $namaJenis }}</option>
            @endforeach
          </select>
        </div>

        <div class="arsip-grid" id="arsipGrid">
          <div class="text-center text-muted py-5">
            <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
            <span class="ms-2">Memuat arsip surat…</span>
          </div>
        </div>
      </div>
    </main>

    <footer class="app-footer">
      <p>© 2026 SURATIN · {{ config('suratin.kelurahan') }}</p>
      <p class="text-muted small">Terhubung ke basis data Laravel</p>
    </footer>
  </div>

  <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title d-flex align-items-center gap-2">
            <i class="bi bi-shield-check text-primary"></i> Pratinjau Surat Arsip
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body" id="previewBody"></div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
          <a href="#" target="_blank" class="btn btn-outline-primary rounded-pill" id="btnPrintPreview" hidden>
            <i class="bi bi-printer"></i> Cetak PDF
          </a>
          <a href="#" class="btn btn-primary rounded-pill" id="btnDownloadPreview">
            <i class="bi bi-download"></i> Unduh Surat
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle"></i> Hapus arsip surat?</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body" id="deleteBody"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-danger rounded-pill" id="btnConfirmDelete">
            <i class="bi bi-trash3"></i> Hapus permanen
          </button>
        </div>
      </div>
    </div>
  </div>

  <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastContainer"></div>

  <script>
    window.SURATIN_ARSIP = @json($arsipJson);
    window.SURATIN_ARSIP_META = {
      dataUrl: @json(route('arsip.data')),
      clearExpiredUrl: @json(route('arsip.destroy-expired')),
      isAdmin: @json(auth()->user()->hasRole('admin')),
      kelurahan: @json(config('suratin.kelurahan')),
      kecamatan: @json(config('suratin.kecamatan')),
      kota: @json(config('suratin.kota')),
    };
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/js/arsip-surat.js') }}"></script>
</body>
</html>
