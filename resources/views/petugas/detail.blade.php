<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Verifikasi Berkas {{ $pengajuan->kode }} — SURATIN</title>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/verifikasi-detail.css') }}">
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
                <a class="icon-btn" href="{{ route('petugas.antrean') }}" title="Kembali" aria-label="Kembali">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div class="tb-titles">
                    <h1>Verifikasi Berkas</h1>
                    <div class="sub">{{ $pengajuan->jenisSurat->nama }} &middot; {{ $pengajuan->nama_pemohon }}</div>
                </div>
            </header>
            <main class="page-content">
                @include('partials.flash')

                @php
                    $pillClass = match ($pengajuan->status) {
                        'menunggu' => 'wait',
                        'diteruskan' => 'info',
                        'disetujui', 'selesai' => 'ok',
                        default => 'rej',
                    };
                @endphp
                <div class="card-soft detail-banner mb-3">
                    <span class="b-ico"><i class="bi {{ $pengajuan->jenisSurat->ikon }}"></i></span>
                    <div class="flex-grow-1">
                        <div class="b-title">{{ $pengajuan->jenisSurat->nama }}</div>
                        <div class="b-sub">{{ $pengajuan->kode }} &middot; Diajukan {{ $pengajuan->tanggal_pengajuan->locale('id')->translatedFormat('d F Y, H.i') }} WIB</div>
                    </div>
                    <span class="pill {{ $pillClass }}">
                        <i class="bi {{ $pengajuan->status_icon }}"></i>{{ $pengajuan->status_label }}
                    </span>
                    <span class="pill neutral">
                        <i class="bi bi-person"></i>{{ $pengajuan->nama_pemohon }}
                    </span>
                </div>
                <div class="row g-3">
                    <div class="col-12 col-xl-7">
                        <div class="card-soft doc-card">
                            <div class="doc-toolbar">
                                <span class="doc-file-ic"><i class="bi bi-file-earmark-text"></i></span>
                                <span class="doc-filename">{{ $pengajuan->kode }}_draft.html</span>
                                <div class="ms-auto d-flex align-items-center gap-2">
                                    <span class="pill neutral">Halaman 1/1</span>
                                    <a href="{{ route('surat.cetak', $pengajuan) }}" target="_blank" class="btn-sm-soft text-decoration-none">
                                        <i class="bi bi-printer"></i>Cetak
                                    </a>
                                </div>
                            </div>
                            <div class="doc-viewport">
                                <article class="doc-paper">
                                    <div class="doc-letterhead">
                                        <div class="lh-1">PEMERINTAH {{ mb_strtoupper(config('suratin.kota')) }}</div>
                                        <div class="lh-2">{{ mb_strtoupper(config('suratin.kecamatan')) }}</div>
                                        <div class="lh-3">{{ mb_strtoupper(config('suratin.kelurahan')) }}</div>
                                        <div class="lh-addr">{{ config('suratin.alamat') }} &middot; Telp. {{ config('suratin.telepon') }} &middot; Email: {{ config('suratin.email') }}</div>
                                    </div>
                                    <hr class="doc-rule">
                                    <div class="doc-title">{{ $pengajuan->jenisSurat->judul_dokumen }}</div>
                                    <div class="doc-no">Nomor: {{ $pengajuan->nomor_surat ?? '—' }}</div>
                                    <p class="doc-p">Yang bertanda tangan di bawah ini, Kepala {{ config('suratin.kelurahan') }} {{ config('suratin.kecamatan') }} {{ config('suratin.kota') }}, dengan ini menerangkan bahwa nama tersebut di bawah ini adalah benar warga {{ config('suratin.kelurahan') }} dan yang bersangkutan mengajukan permohonan {{ $pengajuan->jenisSurat->nama }}.</p>
                                    <table class="doc-table">
                                        <tr><td>Nama Lengkap</td><td>:</td><td>{{ $pengajuan->nama_pemohon }}</td></tr>
                                        <tr><td>NIK</td><td>:</td><td>{{ $pengajuan->nik_pemohon }}</td></tr>
                                        <tr><td>Alamat</td><td>:</td><td>{{ $pengajuan->alamat_pemohon }}</td></tr>
                                        <tr><td>No. Handphone</td><td>:</td><td>{{ $pengajuan->telepon_pemohon }}</td></tr>
                                        <tr><td>Jenis Permohonan</td><td>:</td><td>{{ $pengajuan->jenisSurat->nama }}</td></tr>
                                        <tr><td>Keperluan</td><td>:</td><td>{{ $pengajuan->keperluan }}</td></tr>
                                        <tr><td>Jumlah Berkas</td><td>:</td><td>{{ $pengajuan->lampiran->count() }}</td></tr>
                                    </table>
                                    <p class="doc-p">Demikian surat pengantar ini dibuat dengan sebenarnya, untuk dipergunakan sebagaimana mestinya.</p>
                                    <div class="doc-sign">{{ config('suratin.kota') }}, {{ $pengajuan->tanggal_pengajuan->locale('id')->translatedFormat('d F Y') }}</div>
                                    @if ($pengajuan->signature_path)
                                        <div class="text-end mt-2">
                                            <img src="{{ route('surat.signature', $pengajuan) }}" alt="Tanda tangan digital" style="max-height: 60px;">
                                        </div>
                                    @endif
                                </article>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-5">
                        <div class="card-soft panel-card mb-3">
                            <h2 class="panel-title">Data Pemohon</h2>
                            <p class="panel-sub">Verifikasi kesesuaian identitas</p>
                            <ul class="info-list">
                                <li><span>Nama Lengkap</span><strong>{{ $pengajuan->nama_pemohon }}</strong></li>
                                <li><span>NIK</span><strong>{{ $pengajuan->nik_pemohon }}</strong></li>
                                <li><span>No. Handphone</span><strong>{{ $pengajuan->telepon_pemohon }}</strong></li>
                                <li><span>Email</span><strong>{{ $pengajuan->email_pemohon ?? '-' }}</strong></li>
                                <li><span>Alamat</span><strong>{{ $pengajuan->alamat_pemohon }}</strong></li>
                                <li><span>Jenis Surat</span><strong>{{ $pengajuan->jenisSurat->nama }}</strong></li>
                                <li><span>Berkas</span><strong>{{ $pengajuan->lampiran->count() }} lampiran</strong></li>
                            </ul>
                        </div>
                        <div class="card-soft panel-card mb-3">
                            <h2 class="panel-title">Berkas Lampiran</h2>
                            <p class="panel-sub">Klik untuk melihat pratinjau</p>
                            <div class="mt-3">
                                @forelse ($pengajuan->lampiran as $file)
                                    <div class="file-item">
                                        <span class="file-ic"><i class="bi {{ $file->icon }}"></i></span>
                                        <div>
                                            <div class="file-n">{{ $file->nama_asli }}</div>
                                            <div class="file-s">{{ $file->ukuran_label }}</div>
                                        </div>
                                        <a href="{{ route('berkas.show', $file) }}" target="_blank" class="file-eye" title="Pratinjau">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                @empty
                                    <div class="text-muted small">Tidak ada lampiran.</div>
                                @endforelse
                            </div>
                        </div>

                        <div class="card-soft panel-card">
                            <h2 class="panel-title">Checklist Verifikasi</h2>
                            @if ($pengajuan->status === 'menunggu' && auth()->user()->hasRole('petugas', 'admin'))
                                <p class="panel-sub">Centang seluruh poin sebelum meneruskan</p>
                                @php
                                    $checklistItems = [
                                        'KTP dan Kartu Keluarga sesuai dengan data pemohon',
                                        'Seluruh dokumen pendukung terbaca jelas dan tidak terpotong',
                                        'Data formulir lengkap, konsisten, dan sesuai persyaratan',
                                        'Berkas memenuhi persyaratan khusus jenis surat',
                                    ];
                                @endphp
                                <form id="verifyForm" method="POST" action="{{ route('petugas.teruskan', $pengajuan) }}" class="mt-3">
                                    @csrf
                                    @foreach ($checklistItems as $item)
                                        <label class="check-item">
                                            <input type="checkbox" name="checklist[]" value="{{ $item }}">
                                            <span>{{ $item }}</span>
                                        </label>
                                    @endforeach
                                    <div class="check-label">Catatan Petugas</div>
                                    <textarea name="catatan_petugas" id="catatanPetugas" class="form-control note-area" rows="3" placeholder="Catatan kelengkapan berkas (wajib jika menolak)">{{ old('catatan_petugas') }}</textarea>
                                    <div class="check-actions">
                                        <button type="submit" formaction="{{ route('petugas.tolak', $pengajuan) }}" class="btn-reject" id="btnTolak">
                                            <i class="bi bi-x-lg"></i>Tolak Berkas
                                        </button>
                                        <button type="submit" class="btn-brand justify-content-center" id="btnTeruskan">
                                            <i class="bi bi-send"></i>Setujui &amp; Teruskan
                                        </button>
                                    </div>
                                </form>
                            @else
                                <p class="panel-sub">Ringkasan status verifikasi pengajuan ini</p>
                                <div class="mt-3 small">
                                    @if ($pengajuan->catatan_petugas)
                                        <div class="p-2 rounded-3 bg-light border mb-2"><strong>Catatan Petugas:</strong> {{ $pengajuan->catatan_petugas }}</div>
                                    @endif
                                    @if ($pengajuan->catatan_kades)
                                        <div class="p-2 rounded-3 bg-light border mb-2"><strong>Catatan Kades:</strong> {{ $pengajuan->catatan_kades }}</div>
                                    @endif
                                    @if ($pengajuan->catatan_penolakan)
                                        <div class="p-2 rounded-3 border mb-2" style="background:#fef2f2; color:#991b1b;"><strong>Alasan Penolakan:</strong> {{ $pengajuan->catatan_penolakan }}</div>
                                    @endif
                                    @if ($pengajuan->status === 'selesai')
                                        <a href="{{ route('surat.download', $pengajuan) }}" class="btn-brand w-100 justify-content-center mt-2 text-decoration-none">
                                            <i class="bi bi-download"></i>Unduh Surat Terbit
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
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
        <script>
            document.getElementById('btnTolak')?.addEventListener('click', function (e) {
                const note = document.getElementById('catatanPetugas').value.trim();
                if (note.length < 5) {
                    e.preventDefault();
                    alert('Harap isi alasan penolakan minimal 5 karakter pada kolom Catatan Petugas.');
                    document.getElementById('catatanPetugas').focus();
                }
            });
            document.getElementById('btnTeruskan')?.addEventListener('click', function (e) {
                const checked = document.querySelectorAll('#verifyForm input[name="checklist[]"]:checked').length;
                if (checked < 4) {
                    e.preventDefault();
                    alert('Harap centang seluruh 4 poin checklist verifikasi sebelum meneruskan ke Kepala Desa.');
                }
            });
        </script>
    </body>
</html>
