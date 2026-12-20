<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Warga — SURATIN Sistem Urusan Administrasi Terintegrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard-warga.css') }}">
</head>
<body>

<div class="dashboard-wrapper">

    <aside class="sidebar">
        <div>
            <div class="p-3 border-bottom">
                <div class="brand-box">
                    <div>
                        <p class="brand-title">SURATIN</p>
                        <span class="brand-subtitle">SISTEM URUSAN ADMINISTRASI TERINTEGRASI</span>
                    </div>
                </div>
            </div>

            <div class="sidebar-nav">
                <div class="sidebar-section-label">RUANG WARGA</div>
                <a href="{{ route('warga.dashboard') }}" class="nav-item-link active">
                    <i class="bi bi-grid"></i> Dashboard
                </a>
                <a href="{{ route('warga.ajukan') }}" class="nav-item-link">
                    <i class="bi bi-file-earmark-plus"></i> Ajukan Surat
                </a>
                <a href="{{ route('warga.lacak') }}" class="nav-item-link">
                    <i class="bi bi-search"></i> Lacak Surat
                </a>
                <a href="{{ route('profil.index') }}" class="nav-item-link">
                    <i class="bi bi-person"></i> Profil Saya
                </a>
                @if ($user->hasRole('admin'))
                    <div class="sidebar-section-label mt-3">AKSES LAIN</div>
                    <a href="{{ route('admin.dashboard') }}" class="nav-item-link">
                        <i class="bi bi-speedometer2"></i> Dashboard Admin
                    </a>
                @endif
            </div>
        </div>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2 mb-2 px-1" style="font-size: 0.72rem; color: var(--text-muted);">
                <span class="d-inline-block rounded-circle" style="width: 7px; height: 7px; background: var(--primary);"></span>
                {{ $user->role_label }} · {{ config('suratin.kelurahan') }}
            </div>
            <div class="user-mini-card">
                <div class="d-flex align-items-center gap-2">
                    <div class="avatar-circle">{{ $user->initials }}</div>
                    <div style="line-height: 1.2;">
                        <div class="fw-bold" style="font-size: 0.78rem;">{{ $user->name }}</div>
                        <div class="text-muted" style="font-size: 0.65rem;">NIK {{ $user->nik ?? '-' }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-link p-0 text-muted" title="Keluar"><i class="bi bi-box-arrow-right"></i></button>
                </form>
            </div>
        </div>
    </aside>

    <div class="main-panel">

        <header class="topbar">
            <div>
                <div class="text-muted mb-1" style="font-size: 0.72rem;">
                    SURATIN / <span class="text-dark fw-medium">Dashboard Warga</span>
                </div>
                <h5 class="fw-bold mb-0">Dashboard Warga</h5>
                <small class="text-muted" style="font-size: 0.78rem;">Ringkasan pengajuan surat dan aktivitas Anda di {{ config('suratin.kelurahan') }}.</small>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('profil.index') }}" class="d-flex align-items-center gap-2 border rounded-pill px-3 py-1 bg-white ms-1 text-decoration-none text-dark">
                    <div class="avatar-circle" style="width: 28px; height: 28px; font-size: 0.68rem;">{{ $user->initials }}</div>
                    <div style="line-height: 1.1;">
                        <div class="fw-bold" style="font-size: 0.75rem;">{{ $user->name }}</div>
                        <div class="text-muted" style="font-size: 0.65rem;">{{ $user->role_label }}</div>
                    </div>
                </a>
            </div>
        </header>

        <main class="content-area">
            @include('partials.flash')

            <div class="d-flex justify-content-end gap-2 mb-3">
                <a href="{{ route('warga.lacak') }}" class="btn btn-white bg-white border rounded-3 px-3 py-2 fw-semibold" style="font-size: 0.82rem;">
                    <i class="bi bi-search me-1"></i> Lacak Surat
                </a>
                <a href="{{ route('warga.ajukan') }}" class="btn-emerald text-decoration-none d-inline-flex align-items-center">
                    <i class="bi bi-plus-lg me-1"></i> Ajukan Surat
                </a>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-8">
                    <div class="hero-banner">
                        <div>
                            <div class="pill-badge mb-2">
                                <i class="bi bi-stars"></i> {{ $sapaan }}, {{ $namaDepan }}
                            </div>
                            <h3 class="fw-bold mb-2" style="font-size: 1.65rem;">Semua surat kelurahan,<br>dalam satu genggaman.</h3>
                            <p class="text-muted mb-4" style="max-width: 520px; font-size: 0.85rem;">
                                Ajukan surat keterangan, pembaruan KTP/KK, akta, pantau verifikasi petugas hingga pengesahan TTD Kepala Desa secara online.
                            </p>
                            <div class="d-flex gap-2 mb-4">
                                <a href="{{ route('warga.ajukan') }}" class="btn-emerald text-decoration-none"><i class="bi bi-plus-lg me-1"></i> Ajukan Surat</a>
                                <a href="{{ route('warga.lacak') }}" class="btn bg-white border rounded-3 px-3 py-2 fw-semibold" style="font-size: 0.85rem;"><i class="bi bi-search me-1"></i> Lacak Surat</a>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-3 text-muted" style="font-size: 0.74rem;">
                            <span><i class="bi bi-person-vcard text-success me-1"></i> NIK {{ $user->nik ?? '-' }}</span>
                            <span><i class="bi bi-building text-success me-1"></i> {{ config('suratin.kelurahan') }}</span>
                            <span><i class="bi bi-check-circle text-success me-1"></i> Akun aktif</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card-clean h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Status Terbaru</h6>
                            <small class="text-muted" style="font-size: 0.75rem;">Pengajuan paling akhir Anda</small>

                            <div class="d-flex justify-content-between align-items-center my-3">
                                <div class="feature-card-icon"><i class="bi bi-file-earmark-text"></i></div>
                                <a href="{{ route('warga.lacak') }}" class="text-decoration-none fw-semibold" style="font-size: 0.78rem; color: var(--primary);">Lacak <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>

                        @if ($terbaru)
                            @php
                                $pillClass = match ($terbaru->status) {
                                    'menunggu' => 'status-waiting',
                                    'diteruskan' => 'status-waiting',
                                    'disetujui' => 'status-approved',
                                    'selesai' => 'status-done',
                                    default => 'status-rejected',
                                };
                            @endphp
                            <div class="p-3 rounded-3 border bg-light">
                                <div class="d-flex align-items-start gap-2">
                                    <div class="feature-card-icon"><i class="bi {{ $terbaru->jenisSurat->ikon }}"></i></div>
                                    <div>
                                        <div class="fw-bold" style="font-size: 0.85rem;">{{ $terbaru->jenisSurat->nama }}</div>
                                        <div class="text-muted mb-2" style="font-size: 0.72rem;">{{ $terbaru->kode }} · {{ $terbaru->tanggal_pengajuan->locale('id')->translatedFormat('d F Y') }}</div>
                                        <span class="status-pill {{ $pillClass }}"><i class="bi {{ $terbaru->status_icon }}"></i> {{ $terbaru->status_label }}</span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="p-3 rounded-3 border bg-light text-muted small">
                                Belum ada pengajuan surat. Klik <strong>Ajukan Surat</strong> untuk memulai.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="card-clean">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="feature-card-icon"><i class="bi bi-file-earmark-text"></i></div>
                            <span class="status-pill status-done">Semua waktu</span>
                        </div>
                        <h3 class="fw-bold mb-0">{{ $total }}</h3>
                        <small class="text-muted" style="font-size: 0.76rem;">Total Pengajuan</small>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-clean">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="feature-card-icon" style="background:#fef3c7; color:#b45309;"><i class="bi bi-clock"></i></div>
                            <span class="status-pill status-waiting">{{ $menunggu }} menunggu</span>
                        </div>
                        <h3 class="fw-bold mb-0">{{ $proses }}</h3>
                        <small class="text-muted" style="font-size: 0.76rem;">Sedang Diproses</small>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-clean">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="feature-card-icon"><i class="bi bi-check2-circle"></i></div>
                            <span class="status-pill status-done">Siap diunduh</span>
                        </div>
                        <h3 class="fw-bold mb-0">{{ $selesai }}</h3>
                        <small class="text-muted" style="font-size: 0.76rem;">Surat Selesai</small>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-clean">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="feature-card-icon" style="background:#fee2e2; color:#b91c1c;"><i class="bi bi-x-circle"></i></div>
                            <span class="status-pill status-rejected">Perlu perbaikan</span>
                        </div>
                        <h3 class="fw-bold mb-0">{{ $ditolak }}</h3>
                        <small class="text-muted" style="font-size: 0.76rem;">Ditolak / Revisi</small>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-8">
                    <div class="card-clean h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="fw-bold mb-0">Pengajuan Terbaru</h6>
                                <small class="text-muted" style="font-size: 0.75rem;">Daftar pengajuan surat Anda</small>
                            </div>
                            <a href="{{ route('warga.lacak') }}" class="text-decoration-none fw-semibold" style="font-size: 0.78rem; color: var(--primary);">Lihat semua <i class="bi bi-arrow-right"></i></a>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle mb-0" style="font-size: 0.82rem;">
                                <thead class="text-muted" style="font-size: 0.7rem; letter-spacing: 0.05em;">
                                    <tr>
                                        <th>JENIS SURAT</th>
                                        <th>TANGGAL</th>
                                        <th>STATUS</th>
                                        <th class="text-end">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($daftarPengajuan as $item)
                                        @php
                                            $pillClass = match ($item->status) {
                                                'menunggu', 'diteruskan' => 'status-waiting',
                                                'disetujui' => 'status-approved',
                                                'selesai' => 'status-done',
                                                default => 'status-rejected',
                                            };
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="feature-card-icon"><i class="bi {{ $item->jenisSurat->ikon }}"></i></div>
                                                    <div>
                                                        <div class="fw-semibold">{{ $item->jenisSurat->nama }}</div>
                                                        <div class="text-muted" style="font-size: 0.7rem;">{{ $item->kode }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-muted">{{ $item->tanggal_pengajuan->locale('id')->translatedFormat('d F Y') }}</td>
                                            <td><span class="status-pill {{ $pillClass }}"><i class="bi {{ $item->status_icon }}"></i> {{ $item->status_label }}</span></td>
                                            <td class="text-end"><a href="{{ route('warga.lacak', ['kode' => $item->kode]) }}" class="btn btn-light border btn-sm rounded-3" style="font-size:0.75rem;"><i class="bi bi-eye me-1"></i>Detail</a></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">Belum ada pengajuan surat.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card-clean h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-0">Aksi Cepat</h6>
                            <small class="text-muted d-block mb-3" style="font-size: 0.75rem;">Pintasan layanan warga</small>

                            <a href="{{ route('warga.ajukan') }}" class="quick-action-item">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="feature-card-icon"><i class="bi bi-file-earmark-plus"></i></div>
                                    <div>
                                        <div class="fw-bold" style="font-size: 0.82rem;">Ajukan Surat Baru</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">Isi formulir &amp; unggah berkas</div>
                                    </div>
                                </div>
                                <i class="bi bi-arrow-right text-muted"></i>
                            </a>

                            <a href="{{ route('warga.lacak') }}" class="quick-action-item">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="feature-card-icon"><i class="bi bi-search"></i></div>
                                    <div>
                                        <div class="fw-bold" style="font-size: 0.82rem;">Lacak Pengajuan</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">Cek status &amp; timeline surat</div>
                                    </div>
                                </div>
                                <i class="bi bi-arrow-right text-muted"></i>
                            </a>

                            <a href="{{ route('profil.index') }}" class="quick-action-item">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="feature-card-icon"><i class="bi bi-person"></i></div>
                                    <div>
                                        <div class="fw-bold" style="font-size: 0.82rem;">Kelola Profil</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">Perbarui data pribadi</div>
                                    </div>
                                </div>
                                <i class="bi bi-arrow-right text-muted"></i>
                            </a>
                        </div>

                        <div class="p-3 rounded-3 mt-2" style="background: var(--primary-light); color: #047857; font-size: 0.75rem;">
                            <i class="bi bi-clock me-1"></i> Pengajuan diproses pada hari kerja, pukul 08.00–15.00 WIB.
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-clean mb-4">
                <h6 class="fw-bold mb-0">Layanan Surat</h6>
                <small class="text-muted d-block mb-3" style="font-size: 0.75rem;">Pilih jenis surat atau dokumen kependudukan yang ingin Anda ajukan</small>

                <div class="row g-3">
                    @foreach ($layananSurat->take(6) as $layanan)
                        <div class="col-md-4">
                            <a href="{{ route('warga.ajukan', ['jenis' => $layanan->id]) }}" class="quick-action-item h-100 mb-0">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="feature-card-icon"><i class="bi {{ $layanan->ikon }}"></i></div>
                                    <div>
                                        <div class="fw-bold" style="font-size: 0.82rem;">{{ $layanan->nama }}</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">{{ $layanan->deskripsi }}</div>
                                    </div>
                                </div>
                                <i class="bi bi-arrow-right text-muted"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <footer class="d-flex justify-content-between text-muted pt-2 border-top" style="font-size: 0.72rem;">
                <span>© 2026 SURATIN · {{ config('suratin.kelurahan') }}</span>
                <span>Terhubung ke basis data Laravel</span>
            </footer>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
