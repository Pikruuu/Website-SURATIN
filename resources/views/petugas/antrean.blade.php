<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Verifikasi Surat — SURATIN</title>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/verifikasi-antrean.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/unified-sidebar.css') }}">
    </head>
    <body class="has-sr-sidebar">
        <input type="checkbox" id="menuToggle" class="menu-toggle" hidden>
        @include('components.sidebar-petugas', ['active' => 'verifikasi'])
        <div class="app-main">
            <header class="topbar">
                <label for="menuToggle" class="icon-btn d-lg-none" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </label>
                <div class="tb-titles">
                    <h1>Verifikasi Surat</h1>
                    <div class="sub">Periksa kelengkapan berkas dan teruskan pengajuan ke Kepala Desa.</div>
                </div>
            </header>
            <main class="page-content">
                @include('partials.flash')

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-4">
                        <div class="card-soft stat-card tint-orange">
                            <div class="stat-top">
                                <span class="stat-ico si-orange"><i class="bi bi-clock"></i></span>
                                <span class="stat-badge sb-orange">Antrean</span>
                            </div>
                            <div class="stat-val">{{ $counts['menunggu'] }}</div>
                            <div class="stat-label">Menunggu Verifikasi</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card-soft stat-card tint-blue">
                            <div class="stat-top">
                                <span class="stat-ico si-blue"><i class="bi bi-send"></i></span>
                                <span class="stat-badge sb-blue">Diteruskan</span>
                            </div>
                            <div class="stat-val">{{ $counts['diteruskan'] }}</div>
                            <div class="stat-label">Menunggu Kades</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card-soft stat-card tint-green">
                            <div class="stat-top">
                                <span class="stat-ico si-green"><i class="bi bi-file-earmark-check"></i></span>
                                <span class="stat-badge sb-green">Siap terbit</span>
                            </div>
                            <div class="stat-val">{{ $counts['disetujui'] }}</div>
                            <div class="stat-label">Disetujui Kades</div>
                        </div>
                    </div>
                </div>
                <div class="card-soft queue-card" id="queueCard">
                    <div class="queue-head">
                        <div>
                            <h2 class="panel-title">Antrean Verifikasi Berkas</h2>
                            <p class="panel-sub">Tinjau kelengkapan dokumen dan teruskan ke Kepala Desa</p>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-md-5">
                            <div class="field">
                                <i class="bi bi-search"></i>
                                <input type="text" class="form-control soft-input" placeholder="Cari kode, nama, atau NIK..." data-search>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <select class="form-select soft-input" data-jenis>
                                <option value="">Semua jenis surat</option>
                                @foreach ($jenisSuratList as $j)
                                    <option value="{{ $j->nama }}">{{ $j->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <select class="form-select soft-input" data-sort>
                                <option value="tanggal-desc">Terbaru</option>
                                <option value="tanggal-asc">Terlama</option>
                                <option value="nama-asc">Nama A-Z</option>
                                <option value="status">Status</option>
                            </select>
                        </div>
                    </div>
                    <div class="tabs mb-3">
                        <button type="button" class="tab active" data-filter="semua">Semua <span class="n">{{ $counts['semua'] }}</span></button>
                        <button type="button" class="tab" data-filter="menunggu">Menunggu <span class="n">{{ $counts['menunggu'] }}</span></button>
                        <button type="button" class="tab" data-filter="diteruskan">Terverifikasi <span class="n">{{ $counts['diteruskan'] }}</span></button>
                        <button type="button" class="tab" data-filter="disetujui">Disetujui <span class="n">{{ $counts['disetujui'] }}</span></button>
                        <button type="button" class="tab" data-filter="selesai">Selesai <span class="n">{{ $counts['selesai'] }}</span></button>
                        <button type="button" class="tab" data-filter="ditolak">Ditolak <span class="n">{{ $counts['ditolak'] }}</span></button>
                    </div>
                    <div class="table-responsive">
                        <table class="table app-table align-middle">
                            <thead>
                                <tr>
                                    <th>Jenis Surat</th>
                                    <th>Pemohon</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $avColors = ['av-green', 'av-mint', 'av-teal', 'av-blue']; @endphp
                                @foreach ($all as $item)
                                    @php
                                        $pillClass = match ($item->status) {
                                            'menunggu' => 'wait',
                                            'diteruskan' => 'info',
                                            'disetujui', 'selesai' => 'ok',
                                            'ditolak' => 'rej',
                                            default => 'neutral',
                                        };
                                        $av = $avColors[$item->user_id % count($avColors)];
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="type-cell">
                                                <span class="type-ico"><i class="bi {{ $item->jenisSurat->ikon }}"></i></span>
                                                <div>
                                                    <div class="type-title">{{ $item->jenisSurat->nama }}</div>
                                                    <div class="type-code">{{ $item->kode }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="person">
                                                <span class="avatar avatar-sm {{ $av }}">{{ $item->initials }}</span>
                                                <div>
                                                    <div class="nm">{{ $item->nama_pemohon }}</div>
                                                    <div class="nik">{{ $item->nik_pemohon }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="date-cell">{{ $item->tanggal_pengajuan->locale('id')->translatedFormat('d F Y') }}</td>
                                        <td>
                                            <span class="pill {{ $pillClass }}">
                                                <i class="bi {{ $item->status_icon }}"></i>{{ $item->status_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <a class="btn-row view" href="{{ route('petugas.detail', $item) }}">
                                                <i class="bi bi-eye"></i>Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="queue-foot">
                        <span>Menampilkan <span data-foot-count>{{ $counts['semua'] }}</span> pengajuan</span>
                        <span>Urut berdasarkan prioritas antrean</span>
                    </div>
                </div>
            </main>
            <footer class="app-footer">
                <span>&copy; 2026 Sistem Urusan Administrasi Terintegrasi &middot; {{ config('suratin.kelurahan') }}</span>
                <span>Terhubung ke basis data Laravel</span>
            </footer>
        </div>
        <label for="menuToggle" class="sidebar-overlay" aria-label="Tutup menu"></label>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('assets/js/filter-sort.js') }}"></script>
    </body>
</html>
