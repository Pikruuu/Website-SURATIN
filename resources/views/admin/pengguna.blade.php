<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Manajemen Pengguna — SURATIN</title>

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
<body class="page-management page-pengguna has-sr-sidebar">

  @include('components.sidebar-admin', ['active' => 'pengguna', 'menungguCount' => $menungguCount])

  <div class="app-main">
    <header class="app-header">
      <div class="header-title-row">
        <div>
          <h1 class="page-title">Manajemen Pengguna</h1>
          <p class="page-subtitle">CRUD akun warga, petugas, kepala desa, dan admin sistem.</p>
        </div>
        <div class="page-actions">
          <button type="button" class="btn btn-primary btn-sm rounded-pill btn-tambah">
            <i class="bi bi-plus-lg"></i> Tambah Pengguna
          </button>
        </div>
      </div>
    </header>

    <main class="app-content">
      @include('partials.flash')

      <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="stat-card">
            <p class="stat-value" id="statTotal">0</p>
            <p class="stat-label">Seluruh Pengguna</p>
            <p class="stat-caption">Semua role</p>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="stat-card">
            <p class="stat-value" id="statWarga">0</p>
            <p class="stat-label">Akun Warga</p>
            <p class="stat-caption">Pemohon surat</p>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="stat-card">
            <p class="stat-value" id="statPetugas">0</p>
            <p class="stat-label">Akun Petugas</p>
            <p class="stat-caption">Verifikator kelurahan</p>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="stat-card stat-card-orange">
            <p class="stat-value" id="statPejabat">0</p>
            <p class="stat-label">Kades &amp; Admin</p>
            <p class="stat-caption">Pejabat sistem</p>
          </div>
        </div>
      </div>

      <section class="card-mcp p-0 overflow-hidden">
        <div class="card-mcp-head p-3 pb-0 mb-3">
          <div>
            <h3 class="card-mcp-title">Daftar Pengguna</h3>
            <p class="card-mcp-sub">Kelola akun, role assignment, dan reset kata sandi.</p>
          </div>
          <div class="page-actions">
            <button type="button" class="btn btn-primary btn-sm rounded-pill btn-tambah">
              <i class="bi bi-plus-lg"></i> Tambah Pengguna
            </button>
          </div>
        </div>

        <div class="p-3 pt-0">
          <div class="toolbar-row">
            <div class="search-box">
              <i class="bi bi-search"></i>
              <input type="text" id="cari" class="form-control" placeholder="Cari nama, NIK, atau email..." />
            </div>
            <button class="chip-btn active" data-role="semua">Semua <span id="chip-semua">0</span></button>
            <button class="chip-btn" data-role="warga">Warga <span id="chip-warga">0</span></button>
            <button class="chip-btn" data-role="petugas">Petugas Kelurahan <span id="chip-petugas">0</span></button>
            <button class="chip-btn" data-role="kades">Kepala Desa <span id="chip-kades">0</span></button>
            <button class="chip-btn" data-role="admin">Admin Sistem <span id="chip-admin">0</span></button>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table-mcp">
            <thead>
              <tr>
                <th>Pengguna</th>
                <th>Email</th>
                <th>Role</th>
                <th>Pengajuan</th>
                <th>Terdaftar</th>
                <th class="cell-right">Aksi</th>
              </tr>
            </thead>
            <tbody id="tabel-user"></tbody>
          </table>
        </div>

        <div class="table-foot">
          <span id="jumlah-tampil">Menampilkan 0 pengguna</span>
          <span>Hak akses mengikuti role yang ditetapkan</span>
        </div>
      </section>
    </main>

    <footer class="app-footer">
      <p>© 2026 SURATIN · {{ config('suratin.kelurahan') }}</p>
      <p class="text-muted small">Terhubung ke basis data Laravel</p>
    </footer>
  </div>

  <div class="modal fade modal-mcp" id="modal-form" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="judul-form"><i class="bi bi-person-plus"></i> Tambah Pengguna</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <p class="card-mcp-sub mb-3">Isi data akun dengan lengkap.</p>
          <form id="form-user">
            <div class="modal-form-grid">
              <div class="full">
                <label for="input-nama">Nama Lengkap</label>
                <input type="text" id="input-nama" class="form-control" placeholder="Masukkan nama lengkap" />
              </div>
              <div>
                <label for="input-nik">NIK</label>
                <input type="text" id="input-nik" class="form-control" maxlength="16" placeholder="16 digit angka" />
              </div>
              <div>
                <label for="input-role">Role</label>
                <select id="input-role" class="form-select">
                  <option value="warga">Warga</option>
                  <option value="petugas">Petugas Kelurahan</option>
                  <option value="kades">Kepala Desa</option>
                  <option value="admin">Admin Sistem</option>
                </select>
              </div>
              <div class="full">
                <label for="input-email">Email</label>
                <input type="email" id="input-email" class="form-control" placeholder="nama@email.com" />
              </div>
              <div class="full" id="field-password">
                <label for="input-password">Kata Sandi</label>
                <input type="password" id="input-password" class="form-control" placeholder="Minimal 6 karakter" />
              </div>
            </div>

            <p class="form-error" id="error-form"></p>

            <div class="d-flex justify-content-end gap-2 mt-2">
              <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary rounded-pill" id="btn-simpan-user">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade modal-mcp" id="modal-konfirmasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="judul-konfirmasi"><i class="bi bi-exclamation-triangle"></i> Yakin?</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <p class="mb-0 text-muted" id="pesan-konfirmasi"></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-danger rounded-pill" id="btn-konfirmasi">Ya</button>
        </div>
      </div>
    </div>
  </div>

  <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastContainer"></div>

  <script>
    window.SURATIN_USERS = @json($usersPayload);
    window.SURATIN_USERS_META = {
      currentUserId: @json($currentUserId),
      storeUrl: @json(route('admin.pengguna.store')),
      baseUrl: @json(url('/admin/pengguna')),
      defaultResetPassword: @json(config('suratin.default_reset_password', 'kelurahan123')),
    };
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/js/manajemen-pengguna.js') }}"></script>
</body>
</html>
