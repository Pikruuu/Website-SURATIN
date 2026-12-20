<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya — SURATIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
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
                <div class="sidebar-section-label">NAVIGASI</div>
                <a href="{{ $user->dashboardRoute() }}" class="nav-item-link">
                    <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                </a>
                <a href="{{ route('profil.index') }}" class="nav-item-link active">
                    <i class="bi bi-person"></i> Profil Saya
                </a>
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
                <div class="text-muted mb-1" style="font-size: 0.72rem;">SURATIN / <span class="text-dark fw-medium">Profil Saya</span></div>
                <h5 class="fw-bold mb-0">Profil Saya</h5>
                <small class="text-muted" style="font-size: 0.78rem;">Perbarui informasi akun dan kata sandi Anda.</small>
            </div>
            <a href="{{ $user->dashboardRoute() }}" class="btn btn-light border rounded-3 btn-sm px-3 py-2 fw-semibold">
                <i class="bi bi-grid me-1"></i> Dashboard
            </a>
        </header>

        <main class="content-area">
            @include('partials.flash')

            <div class="row g-3">
                <div class="col-lg-7">
                    <div class="card-clean">
                        <h6 class="fw-bold mb-1">Data Pribadi</h6>
                        <small class="text-muted d-block mb-3">NIK tidak dapat diubah secara mandiri; hubungi Admin jika terdapat kesalahan.</small>

                        <form method="POST" action="{{ route('profil.update') }}">
                            @csrf
                            @method('PUT')
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">NIK</label>
                                    <input type="text" class="form-control bg-light" value="{{ $user->nik }}" disabled>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Peran Akun</label>
                                    <input type="text" class="form-control bg-light" value="{{ $user->role_label }}" disabled>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold" for="name">Nama Lengkap</label>
                                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold" for="email">Email</label>
                                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold" for="phone">No. Handphone</label>
                                    <input type="tel" name="phone" id="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold" for="address">Alamat Domisili</label>
                                    <textarea name="address" id="address" rows="3" class="form-control">{{ old('address', $user->address) }}</textarea>
                                </div>
                                <div class="col-12 d-flex justify-content-end">
                                    <button type="submit" class="btn-emerald"><i class="bi bi-check2-circle me-1"></i> Simpan Perubahan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card-clean">
                        <h6 class="fw-bold mb-1">Ubah Kata Sandi</h6>
                        <small class="text-muted d-block mb-3">Gunakan kata sandi yang kuat minimal 6 karakter.</small>

                        <form method="POST" action="{{ route('profil.password') }}">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label small fw-semibold" for="current_password">Kata Sandi Saat Ini</label>
                                <input type="password" name="current_password" id="current_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold" for="new_password">Kata Sandi Baru</label>
                                <input type="password" name="password" id="new_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold" for="new_password_confirmation">Konfirmasi Kata Sandi Baru</label>
                                <input type="password" name="password_confirmation" id="new_password_confirmation" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-outline-success w-100 rounded-3 fw-semibold py-2">
                                <i class="bi bi-key me-1"></i> Perbarui Kata Sandi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
