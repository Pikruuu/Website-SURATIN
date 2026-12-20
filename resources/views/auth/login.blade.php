<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SURATIN Sistem Urusan Administrasi Terintegrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/index.css') }}">
</head>
<body>

<div class="auth-wrapper">

    <div class="auth-left">
        <div class="brand-box">
            <div>
                <p class="brand-title">SURATIN</p>
                <span class="brand-subtitle">SISTEM URUSAN ADMINISTRASI TERINTEGRASI</span>
            </div>
        </div>

        <div class="my-auto py-4">
            <div class="pill-badge">
                <i class="bi bi-stars"></i> SISTEM URUSAN ADMINISTRASI TERINTEGRASI
            </div>
            <h1 class="hero-heading">
                Urus surat kelurahan,<br>
                <span>tanpa antre.</span>
            </h1>
            <p class="text-muted" style="max-width: 460px; font-size: 0.95rem;">
                Ajukan, pantau, dan unduh surat kelurahan dalam satu platform digital yang aman, transparan, dan real-time.
            </p>

            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-card-icon"><i class="bi bi-send"></i></div>
                    <div>
                        <div class="fw-bold" style="font-size: 0.8rem;">Pengajuan Online</div>
                        <div class="text-muted" style="font-size: 0.72rem;">Tanpa datang ke kantor</div>
                    </div>
                </div>
                <div class="feature-card">
                    <div class="feature-card-icon"><i class="bi bi-search"></i></div>
                    <div>
                        <div class="fw-bold" style="font-size: 0.8rem;">Pelacakan Real-time</div>
                        <div class="text-muted" style="font-size: 0.72rem;">Pantau tiap tahapan</div>
                    </div>
                </div>
                <div class="feature-card">
                    <div class="feature-card-icon"><i class="bi bi-pen"></i></div>
                    <div>
                        <div class="fw-bold" style="font-size: 0.8rem;">Tanda Tangan Digital</div>
                        <div class="text-muted" style="font-size: 0.72rem;">Pengesahan Kepala Desa</div>
                    </div>
                </div>
                <div class="feature-card">
                    <div class="feature-card-icon"><i class="bi bi-archive"></i></div>
                    <div>
                        <div class="fw-bold" style="font-size: 0.8rem;">Arsip 10 Tahun</div>
                        <div class="text-muted" style="font-size: 0.72rem;">Dokumen tersimpan aman</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="stats-row">
            <div>
                <p class="stat-num">{{ $totalArsip > 0 ? number_format(1232 + $totalArsip, 0, ',', '.').'+' : '1.240+' }}</p>
                <span class="stat-label">Surat diterbitkan</span>
            </div>
            <div>
                <p class="stat-num">4</p>
                <span class="stat-label">Peran pengguna</span>
            </div>
            <div>
                <p class="stat-num">{{ config('suratin.retensi_tahun', 10) }}</p>
                <span class="stat-label">Tahun retensi arsip</span>
            </div>
        </div>
    </div>

    <div class="auth-right">
        <button type="button" class="theme-toggle-btn" title="Mode Tampilan" id="themeBtn">
            <i class="bi bi-moon"></i>
        </button>

        <div class="auth-card">
            <h4 class="fw-bold mb-1">Selamat datang kembali</h4>
            <p class="text-muted mb-3" style="font-size: 0.83rem;">Masuk menggunakan NIK dan kata sandi Anda.</p>

            @include('partials.flash')

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="nikInput">NIK <span class="text-danger">*</span></label>
                    <div class="input-group-custom">
                        <i class="bi bi-person-vcard input-icon"></i>
                        <input type="text" name="nik" id="nikInput" value="{{ old('nik') }}" class="form-control-custom" placeholder="16 digit NIK" maxlength="16" inputmode="numeric" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="passInput">Kata Sandi <span class="text-danger">*</span></label>
                    <div class="input-group-custom">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" name="password" id="passInput" class="form-control-custom" placeholder="Masukkan kata sandi" required>
                        <button type="button" class="toggle-pass" onclick="togglePassword('passInput', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4" style="font-size: 0.8rem;">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="rememberMe" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label text-muted" for="rememberMe">Ingat perangkat ini</label>
                    </div>
                    <span class="text-muted" style="font-size: 0.72rem;" title="Hubungi Admin untuk reset kata sandi">Sandi demo: <code>demo12345</code></span>
                </div>

                <button type="submit" class="btn-emerald w-100 mb-4">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                </button>
            </form>

            @if ($demoMode && ! empty($demoAccounts))
                <div class="text-center text-muted mb-3" style="font-size: 0.74rem;">
                    Akun demo — klik untuk masuk langsung
                </div>

                <div class="demo-grid">
                    @foreach ($demoAccounts as $nik => $account)
                        <form method="POST" action="{{ route('login.demo') }}" class="m-0">
                            @csrf
                            <input type="hidden" name="nik" value="{{ $nik }}">
                            <button type="submit" class="demo-btn w-100">
                                <i class="bi {{ $account['icon'] }} text-success"></i>
                                <div>
                                    <div class="fw-bold" style="font-size: 0.76rem;">{{ $account['label'] }}</div>
                                    <div class="text-muted" style="font-size: 0.68rem;">{{ $account['name'] }}</div>
                                </div>
                            </button>
                        </form>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-4 text-center">
            <p class="mb-2" style="font-size: 0.82rem; color: var(--text-muted);">
                Belum punya akun? <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color: var(--primary);">Daftar sebagai warga</a>
            </p>
            <small class="text-muted" style="font-size: 0.7rem;">{{ config('suratin.kelurahan') }} · {{ config('suratin.kecamatan') }} · {{ config('suratin.kota') }}</small>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    document.getElementById('nikInput')?.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 16);
    });
</script>
</body>
</html>
