<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#eff6f2">
  <title>Tinjau &amp; Setujui {{ $pengajuan->kode }} | SURATIN</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/tinjau-approval.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/unified-sidebar.css') }}">
</head>
<body class="has-sr-sidebar">
  @include('components.sidebar-kades', ['active' => 'approval', 'waitingCount' => $waitingCount])

  <main class="app">
    <header class="topbar">
      <button class="icon-button mobile-menu" type="button" id="menuToggle" aria-label="Buka menu"><i class="bi bi-list"></i></button>
      <div class="page-heading">
        <p class="breadcrumb">SURATIN <span>/</span> Tinjau &amp; Setujui Surat</p>
        <h1>Tinjau &amp; Setujui Surat</h1>
        <p>{{ $pengajuan->jenisSurat->nama }} · {{ $pengajuan->nama_pemohon }}</p>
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
      <div class="content detail-content">
        @if (session('error'))
          <div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 16px; border-radius:12px; margin-bottom:14px; font-size:0.86rem;">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
          </div>
        @endif
        @if ($errors->any())
          <div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 16px; border-radius:12px; margin-bottom:14px; font-size:0.86rem;">
            @foreach ($errors->all() as $err)
              <div><i class="bi bi-exclamation-circle-fill"></i> {{ $err }}</div>
            @endforeach
          </div>
        @endif

        <div class="detail-toolbar">
          <a class="button button-outline" href="{{ route('kades.approval') }}"><i class="bi bi-arrow-left"></i> Daftar Approval</a>
        </div>
        <section class="panel document-banner">
          <span class="stat-icon green"><i class="bi {{ $pengajuan->jenisSurat->ikon }}"></i></span>
          <div class="document-name">
            <h2>{{ $pengajuan->jenisSurat->nama }}</h2>
            <p>{{ $pengajuan->kode }} · {{ $pengajuan->nama_pemohon }}</p>
          </div>
          <div class="banner-tags">
            <span class="pill blue-pill"><i class="bi {{ $pengajuan->status_icon }}"></i> {{ $pengajuan->status_label }}</span>
            @if ($pengajuan->diverifikasi_pada)
              <span class="pill neutral-pill"><i class="bi bi-clipboard2-check"></i> Diverifikasi {{ $pengajuan->diverifikasi_pada->locale('id')->translatedFormat('d F Y') }}</span>
            @endif
          </div>
        </section>

        <div class="detail-grid">
          <section class="panel document-preview">
            <div class="preview-toolbar">
              <span><i class="bi bi-file-earmark-text"></i> {{ $pengajuan->kode }}_draft.html</span>
              <div>
                <button class="pill neutral-pill preview-action" id="previewButton" type="button">Pratinjau</button>
                <a class="button button-outline print-button text-decoration-none" href="{{ route('surat.cetak', $pengajuan) }}" target="_blank"><i class="bi bi-printer"></i> Cetak</a>
              </div>
            </div>
            <article class="letter">
              <header class="letter-head">
                <strong>PEMERINTAH {{ mb_strtoupper(config('suratin.kota')) }}</strong>
                <span>{{ mb_strtoupper(config('suratin.kecamatan')) }}</span>
                <b>{{ mb_strtoupper(config('suratin.kelurahan')) }}</b>
                <address>{{ config('suratin.alamat') }} · Telp. {{ config('suratin.telepon') }} · Email: {{ config('suratin.email') }}</address>
              </header>
              <hr>
              <h3>{{ $pengajuan->jenisSurat->judul_dokumen }}</h3>
              <p class="letter-number">Nomor: {{ $pengajuan->nomor_surat ?? '—' }}</p>
              <p>Yang bertanda tangan di bawah ini, Kepala {{ config('suratin.kelurahan') }} {{ config('suratin.kecamatan') }} {{ config('suratin.kota') }}, dengan ini menerangkan bahwa nama tersebut di bawah ini adalah benar warga {{ config('suratin.kelurahan') }} dan mengajukan permohonan untuk keperluan <strong>{{ $pengajuan->keperluan }}.</strong></p>
              <dl class="identity">
                <dt>Nama Lengkap</dt><dd>{{ $pengajuan->nama_pemohon }}</dd>
                <dt>NIK</dt><dd>{{ $pengajuan->nik_pemohon }}</dd>
                <dt>Alamat</dt><dd>{{ $pengajuan->alamat_pemohon }}</dd>
                <dt>No. Handphone</dt><dd>{{ $pengajuan->telepon_pemohon }}</dd>
                <dt>Jenis Surat</dt><dd>{{ $pengajuan->jenisSurat->nama }}</dd>
              </dl>
              <p>Demikian surat keterangan ini dibuat dengan sebenarnya, untuk dipergunakan sebagaimana mestinya.</p>
              <div class="letter-signoff">
                <span>{{ config('suratin.kota') }}, {{ ($pengajuan->diterbitkan_pada ?? $pengajuan->disetujui_pada ?? $pengajuan->tanggal_pengajuan)->locale('id')->translatedFormat('d F Y') }}</span>
                <span>Kepala {{ config('suratin.kelurahan') }}</span>
                @if ($pengajuan->signature_path)
                  <img src="{{ route('surat.signature', $pengajuan) }}" alt="Tanda tangan digital" style="max-height:58px; margin-top:8px;">
                @endif
              </div>
              @if ($pengajuan->status !== 'selesai')
                <span class="watermark">DRAFT</span>
              @endif
            </article>
          </section>

          <div class="decision-column">
            <section class="panel summary-card">
              <h2>Ringkasan Pengajuan</h2>
              <div class="summary-grid">
                <div><small>Pemohon</small><strong>{{ $pengajuan->nama_pemohon }}</strong></div>
                <div><small>NIK</small><strong class="mono">{{ $pengajuan->nik_pemohon }}</strong></div>
                <div><small>Jenis Surat</small><strong>{{ $pengajuan->jenisSurat->nama }}</strong></div>
                <div><small>Keperluan</small><strong>{{ $pengajuan->keperluan }}</strong></div>
                <div class="summary-note">
                  <small>Catatan Petugas</small>
                  <strong>{{ $pengajuan->catatan_petugas ?? 'Belum ada catatan petugas.' }}</strong>
                </div>
              </div>
              @if ($pengajuan->lampiran->isNotEmpty())
                <div style="margin-top:12px; display:flex; flex-wrap:wrap; gap:6px;">
                  @foreach ($pengajuan->lampiran as $f)
                    <a href="{{ route('berkas.show', $f) }}" target="_blank" class="pill neutral-pill text-decoration-none">
                      <i class="bi {{ $f->icon }}"></i> {{ $f->nama_asli }} ({{ $f->ukuran_label }})
                    </a>
                  @endforeach
                </div>
              @endif
            </section>

            <section class="panel decision-card">
              <h2>Keputusan Kepala Desa</h2>
              @if ($pengajuan->status === 'diteruskan')
                <p class="panel-description">Berikan catatan dan tanda tangan digital</p>
                <form id="approvalDecisionForm" method="POST" action="{{ route('kades.setujui', $pengajuan) }}">
                  @csrf
                  <input type="hidden" name="signature_data" id="signatureDataInput" value="">
                  <label class="field-label" for="decisionNote">Catatan / Alasan <span>(wajib jika menolak)</span></label>
                  <textarea name="catatan_kades" id="decisionNote" rows="3" placeholder="Tuliskan catatan persetujuan atau alasan penolakan...">{{ old('catatan_kades') }}</textarea>
                  <div class="signature-wrap">
                    <div class="signature-head">
                      <span><i class="bi bi-pen"></i> Tanda Tangan Digital</span>
                      <button type="button" class="signature-clear" id="clearSignature"><i class="bi bi-arrow-clockwise"></i> Bersihkan</button>
                    </div>
                    <canvas id="signatureCanvas" aria-label="Area tanda tangan digital"></canvas>
                    <small>Gambar tanda tangan Anda pada area di atas menggunakan mouse atau layar sentuh.</small>
                  </div>
                  <div class="decision-actions">
                    <button class="button button-danger" type="submit" formaction="{{ route('kades.tolak', $pengajuan) }}" id="rejectButton">
                      <i class="bi bi-x-lg"></i> Tolak
                    </button>
                    <button class="button button-primary" type="submit" id="approveButton">
                      <i class="bi bi-shield-check"></i> Setujui &amp; Tandatangani
                    </button>
                  </div>
                </form>
              @else
                <p class="panel-description">Pengajuan ini berstatus <strong>{{ $pengajuan->status_label }}</strong>.</p>
                @if ($pengajuan->catatan_kades)
                  <div style="background:#f1f7f4; padding:10px 12px; border-radius:10px; font-size:0.85rem; margin-bottom:10px;">
                    <strong>Catatan Kades:</strong> {{ $pengajuan->catatan_kades }}
                  </div>
                @endif
                @if ($pengajuan->catatan_penolakan)
                  <div style="background:#fef2f2; color:#991b1b; padding:10px 12px; border-radius:10px; font-size:0.85rem; margin-bottom:10px;">
                    <strong>Alasan Penolakan:</strong> {{ $pengajuan->catatan_penolakan }}
                  </div>
                @endif
                @if ($pengajuan->signature_path)
                  <div style="border:1px dashed #bce6d7; padding:12px; border-radius:12px; text-align:center;">
                    <img src="{{ route('surat.signature', $pengajuan) }}" alt="Tanda tangan Kepala Desa" style="max-height:70px;">
                    <div style="font-size:0.75rem; color:#64748b; margin-top:4px;">Telah ditandatangani digital oleh {{ $pengajuan->penyetuju?->name ?? 'Kepala Desa' }}</div>
                  </div>
                @endif
              @endif
            </section>
          </div>
        </div>
        <footer class="footer"><span>© 2026 SURATIN · {{ config('suratin.kelurahan') }}</span><span>Terhubung ke basis data Laravel</span></footer>
      </div>
    </div>
  </main>
  <div class="sidebar-scrim" id="sidebarScrim"></div>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <div class="modal-backdrop" id="previewModal" hidden>
    <section class="preview-modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
      <div class="modal-heading">
        <div>
          <h2 id="modalTitle">Pratinjau Surat</h2>
          <p>{{ $pengajuan->kode }} · {{ $pengajuan->jenisSurat->nama }}</p>
        </div>
        <button class="icon-button" type="button" id="closePreview" aria-label="Tutup pratinjau"><i class="bi bi-x-lg"></i></button>
      </div>
      <p>Dokumen ini menampilkan ringkasan pengajuan yang telah tersimpan di basis data SURATIN.</p>
      <div class="modal-details">
        <span><small>Pemohon</small><strong>{{ $pengajuan->nama_pemohon }}</strong></span>
        <span><small>Keperluan</small><strong>{{ $pengajuan->keperluan }}</strong></span>
        <span><small>Status berkas</small><strong><i class="bi bi-check-circle"></i> {{ $pengajuan->status_label }}</strong></span>
      </div>
      <button class="button button-primary modal-done" type="button" id="donePreview">Kembali ke pengajuan</button>
    </section>
  </div>
  <script src="{{ asset('assets/js/approval.js') }}" defer></script>
</body>
</html>
