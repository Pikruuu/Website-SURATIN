<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Lacak Surat — SURATIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/lacak-surat.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/unified-sidebar.css') }}" />
    <style>
      .tl-step { display: flex; gap: 12px; position: relative; padding-bottom: 16px; }
      .tl-step:not(:last-child)::before { content: ""; position: absolute; left: 15px; top: 32px; bottom: 0; width: 2px; background: #e2e8f0; }
      .tl-step.done::before { background: #10b981; }
      .tl-icon { width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; flex-shrink: 0; font-size: 14px; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }
      .tl-step.done .tl-icon { background: #dcfce7; color: #059669; border-color: #86efac; }
      .tl-step.current .tl-icon { background: #fef3c7; color: #b45309; border-color: #fcd34d; }
      .tl-step.rejected .tl-icon { background: #fee2e2; color: #dc2626; border-color: #fca5a5; }
    </style>
  </head>
  <body class="has-sr-sidebar page-warga-sub">
    @include('components.sidebar', ['active' => 'warga-lacak'])
    <div class="sr-layout-main">
    <header class="topbar">
      <div class="brand">
        <div class="breadcrumb">SURATIN / Lacak Surat</div>
        <h1>Lacak Surat</h1>
        <p>Pantau seluruh pengajuan dan lihat timeline prosesnya.</p>
      </div>
      <a href="{{ route('profil.index') }}" class="user-profile text-decoration-none text-dark">
        <span class="avatar">{{ $user->initials }}</span>
        <div><b>{{ $user->name }}</b><small>{{ $user->role_label }}</small></div>
      </a>
    </header>

    <main class="container">
      <div class="top-action-row">
        <a href="{{ route('warga.dashboard') }}" class="button" style="border:1px solid var(--line); background:var(--white); color:#34443e; margin-right:8px;">Dashboard</a>
        <a href="{{ route('warga.ajukan') }}" class="button button-primary">＋ &nbsp; Ajukan Surat</a>
      </div>

      @include('partials.flash')

      <section class="statistics">
        <article class="stat-card">
          <div class="stat-heading">
            <span class="stat-icon green">▤</span>
            <span class="tag tag-green">Semua</span>
          </div>
          <strong>{{ $counts['all'] }}</strong>
          <p>Total Pengajuan</p>
        </article>
        <article class="stat-card">
          <div class="stat-heading">
            <span class="stat-icon orange">◷</span>
            <span class="tag tag-orange">On process</span>
          </div>
          <strong>{{ $sedangDiproses }}</strong>
          <p>Sedang Diproses</p>
        </article>
        <article class="stat-card">
          <div class="stat-heading">
            <span class="stat-icon teal">✓</span>
            <span class="tag tag-green">Siap unduh</span>
          </div>
          <strong>{{ $counts['done'] }}</strong>
          <p>Surat Selesai</p>
        </article>
      </section>

      <section class="application-panel">
        <div class="panel-title">
          <div>
            <h2>Daftar Pengajuan Saya</h2>
            <p>Pantau status seluruh pengajuan surat Anda</p>
          </div>
          <span class="tag tag-neutral">{{ $counts['all'] }} pengajuan</span>
        </div>

        <div class="toolbar">
          <label class="search-field">
            <span>⌕</span>
            <input
              type="search"
              id="searchInput"
              value="{{ request('kode') }}"
              placeholder="Cari kode atau jenis surat..."
            />
          </label>
          <div class="filter-list">
            <button class="filter active" data-filter="all">Semua {{ $counts['all'] }}</button>
            <button class="filter" data-filter="waiting">Menunggu {{ $counts['waiting'] }}</button>
            <button class="filter" data-filter="verified">Terverifikasi {{ $counts['verified'] }}</button>
            <button class="filter" data-filter="approved">Disetujui {{ $counts['approved'] }}</button>
            <button class="filter" data-filter="done">Selesai {{ $counts['done'] }}</button>
            <button class="filter" data-filter="rejected">Ditolak {{ $counts['rejected'] }}</button>
          </div>
        </div>

        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th>JENIS SURAT</th>
                <th>TANGGAL</th>
                <th>STATUS</th>
                <th>PROGRES</th>
                <th>AKSI</th>
              </tr>
            </thead>
            <tbody id="applicationRows">
              @forelse ($pengajuanList as $item)
                @php
                  $filterKey = match ($item->status) {
                    'menunggu' => 'waiting',
                    'diteruskan' => 'verified',
                    'disetujui' => 'approved',
                    'selesai' => 'done',
                    'ditolak' => 'rejected',
                    default => 'waiting',
                  };
                  $statusClass = match ($item->status) {
                    'menunggu' => 'waiting',
                    'diteruskan' => 'waiting',
                    'disetujui' => 'approved',
                    'selesai' => 'done',
                    'ditolak' => 'rejected',
                    default => 'waiting',
                  };
                  $barColor = match ($item->status) {
                    'menunggu' => '#f5a400',
                    'diteruskan' => '#2f6fd6',
                    default => '',
                  };
                @endphp
                <tr data-status="{{ $filterKey }}">
                  <td>
                    <div class="document">
                      <span class="doc-icon"><i class="bi {{ $item->jenisSurat->ikon }}"></i></span>
                      <div>
                        <b>{{ $item->jenisSurat->nama }}</b>
                        <small>{{ $item->kode }}</small>
                      </div>
                    </div>
                  </td>
                  <td>{{ $item->tanggal_pengajuan->locale('id')->translatedFormat('d F Y') }}</td>
                  <td>
                    <span class="status {{ $statusClass }}">
                      <i class="bi {{ $item->status_icon }}"></i> &nbsp; {{ $item->status_label }}
                    </span>
                  </td>
                  <td>
                    <div class="progress">
                      <i
                        class="{{ $item->status === 'ditolak' ? 'rejected-progress' : '' }}"
                        style="width: {{ $item->progress_percent }}%; {{ $barColor ? "background: {$barColor};" : '' }}"
                      ></i>
                    </div>
                    <small>{{ $item->progress_percent }}% · {{ $item->progress_label }}</small>
                  </td>
                  <td>
                    <button
                      type="button"
                      class="track-button"
                      data-url="{{ route('surat.timeline', $item) }}"
                    >
                      ◎ &nbsp; Lacak
                    </button>
                    @if ($item->status === 'selesai')
                      <a href="{{ route('surat.download', $item) }}" class="track-button text-decoration-none ms-1">
                        <i class="bi bi-download"></i> Unduh
                      </a>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" style="text-align:center; padding:28px;">Belum ada pengajuan surat.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="panel-footer">
          <span id="rowCount">Menampilkan {{ $counts['all'] }} pengajuan</span>
          <span>Data real-time dari server</span>
        </div>
      </section>
    </main>

    <footer>
      <span>SURATIN · {{ config('suratin.kelurahan') }}</span>
      <span>Terhubung ke basis data Laravel</span>
    </footer>
    </div>

    <!-- Modal Timeline -->
    <div class="modal fade" id="trackModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
          <div class="modal-header border-bottom">
            <div>
              <h5 class="modal-title fw-bold mb-0" id="trackTitle">Timeline Pengajuan</h5>
              <small class="text-muted" id="trackSubtitle">-</small>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body" id="trackBody">
            <div class="text-center py-4 text-muted">Memuat timeline…</div>
          </div>
          <div class="modal-footer border-top" id="trackFooter">
            <button type="button" class="btn btn-outline-secondary rounded-3 btn-sm" data-bs-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      const filterButtons = document.querySelectorAll(".filter");
      const rows = [...document.querySelectorAll("#applicationRows tr[data-status]")];
      const searchInput = document.getElementById("searchInput");
      let currentFilter = "all";

      function escapeHtml(s) {
        return String(s ?? "")
          .replace(/&/g, "&amp;").replace(/</g, "&lt;")
          .replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#39;");
      }

      function renderRows() {
        const keyword = searchInput.value.toLowerCase();
        let visible = 0;
        rows.forEach((row) => {
          const matchesFilter =
            currentFilter === "all" || row.dataset.status === currentFilter;
          const matchesSearch = row.innerText.toLowerCase().includes(keyword);
          row.hidden = !(matchesFilter && matchesSearch);
          if (!row.hidden) visible++;
        });
        document.getElementById("rowCount").textContent =
          `Menampilkan ${visible} pengajuan`;
      }

      filterButtons.forEach((button) =>
        button.addEventListener("click", () => {
          filterButtons.forEach((item) => item.classList.remove("active"));
          button.classList.add("active");
          currentFilter = button.dataset.filter;
          renderRows();
        }),
      );
      searchInput.addEventListener("input", renderRows);
      renderRows();

      const trackModal = new bootstrap.Modal(document.getElementById("trackModal"));
      document.querySelectorAll(".track-button[data-url]").forEach((btn) => {
        btn.addEventListener("click", async () => {
          const url = btn.getAttribute("data-url");
          document.getElementById("trackBody").innerHTML = '<div class="text-center py-4 text-muted">Memuat timeline…</div>';
          document.getElementById("trackFooter").innerHTML = '<button type="button" class="btn btn-outline-secondary rounded-3 btn-sm" data-bs-dismiss="modal">Tutup</button>';
          trackModal.show();

          try {
            const res = await fetch(url, { headers: { Accept: "application/json" } });
            if (!res.ok) throw new Error("Gagal mengambil detail pengajuan.");
            const data = await res.json();

            document.getElementById("trackTitle").textContent = data.jenis;
            document.getElementById("trackSubtitle").textContent =
              `${data.kode} · Diajukan ${data.tanggal_pengajuan}${data.nomor_surat ? " · No. " + data.nomor_surat : ""}`;

            let html = '<div class="mb-3">';
            if (data.catatan_penolakan) {
              html += `<div class="alert alert-danger py-2 px-3 small rounded-3"><strong>Catatan Penolakan:</strong> ${escapeHtml(data.catatan_penolakan)}</div>`;
            }
            html += data.timeline.map((step) => `
              <div class="tl-step ${escapeHtml(step.state)}">
                <div class="tl-icon"><i class="bi ${escapeHtml(step.icon)}"></i></div>
                <div class="flex-grow-1">
                  <div class="fw-bold" style="font-size: 0.88rem;">${escapeHtml(step.title)}</div>
                  <div class="text-muted" style="font-size: 0.8rem;">${escapeHtml(step.description)}</div>
                  ${step.time ? `<div class="text-success small mt-1"><i class="bi bi-clock"></i> ${escapeHtml(step.time)}</div>` : ""}
                </div>
              </div>
            `).join("");
            html += '</div>';

            if (data.lampiran && data.lampiran.length > 0) {
              html += '<div class="border-top pt-3"><div class="fw-bold small mb-2">Berkas Lampiran</div><div class="d-flex flex-wrap gap-2">';
              html += data.lampiran.map((f) => `
                <a href="${escapeHtml(f.url)}" target="_blank" class="btn btn-light border btn-sm rounded-3" style="font-size:0.78rem;">
                  <i class="bi bi-paperclip me-1"></i>${escapeHtml(f.nama)} <span class="text-muted">(${escapeHtml(f.ukuran)})</span>
                </a>
              `).join("");
              html += '</div></div>';
            }

            document.getElementById("trackBody").innerHTML = html;

            let footerHtml = '<button type="button" class="btn btn-outline-secondary rounded-3 btn-sm" data-bs-dismiss="modal">Tutup</button>';
            if (data.can_download) {
              footerHtml = `
                <a href="${escapeHtml(data.print_url)}" target="_blank" class="btn btn-outline-success rounded-3 btn-sm"><i class="bi bi-printer me-1"></i>Cetak PDF</a>
                <a href="${escapeHtml(data.download_url)}" class="btn btn-success rounded-3 btn-sm"><i class="bi bi-download me-1"></i>Unduh Surat</a>
              ` + footerHtml;
            }
            document.getElementById("trackFooter").innerHTML = footerHtml;
          } catch (err) {
            document.getElementById("trackBody").innerHTML = `<div class="alert alert-danger">${escapeHtml(err.message)}</div>`;
          }
        });
      });
    </script>
  </body>
</html>
