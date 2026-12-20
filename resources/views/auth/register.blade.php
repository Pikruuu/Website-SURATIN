<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Warga — SURATIN Sistem Urusan Administrasi Terintegrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/register.css') }}">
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
                Satu akun untuk <span>semua<br>layanan.</span>
            </h1>
            <p class="text-muted" style="max-width: 460px; font-size: 0.95rem;">
                Daftarkan diri Anda untuk mengajukan surat keterangan, memantau proses verifikasi, dan mengunduh surat secara daring.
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
                <p class="stat-num">1.240+</p>
                <span class="stat-label">Surat diterbitkan</span>
            </div>
            <div>
                <p class="stat-num">4</p>
                <span class="stat-label">Peran pengguna</span>
            </div>
            <div>
                <p class="stat-num">10</p>
                <span class="stat-label">Tahun retensi arsip</span>
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-card" style="max-width: 480px;">
            <h4 class="fw-bold mb-1">Buat akun warga</h4>
            <p class="text-muted mb-3" style="font-size: 0.82rem;">Lengkapi data diri sesuai KTP untuk mendaftar.</p>

            @include('partials.flash')

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label" for="regName">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="regName" value="{{ old('name') }}" class="form-control-custom no-left-icon" placeholder="Sesuai KTP" required>
                </div>

                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label" for="regNik">NIK <span class="text-danger">*</span></label>
                        <input type="text" name="nik" id="regNik" value="{{ old('nik') }}" class="form-control-custom no-left-icon" placeholder="16 digit NIK" maxlength="16" inputmode="numeric" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label" for="regPhone">No. Handphone <span class="text-danger">*</span></label>
                        <input type="tel" name="phone" id="regPhone" value="{{ old('phone') }}" class="form-control-custom no-left-icon" placeholder="08xxxxxxxxxx" required>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label" for="regEmail">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="regEmail" value="{{ old('email') }}" class="form-control-custom no-left-icon" placeholder="nama@email.com" required>
                </div>

                <div class="mb-2">
                    <label class="form-label" for="regAddress">Alamat Domisili <span class="text-danger">*</span></label>
                    <textarea name="address" id="regAddress" class="form-control-custom no-left-icon" rows="2" placeholder="Jl. ... RT/RW ..." required>{{ old('address') }}</textarea>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label" for="regPass">Kata Sandi <span class="text-danger">*</span></label>
                        <div class="input-group-custom">
                            <input type="password" name="password" id="regPass" class="form-control-custom no-left-icon pe-4" placeholder="Min. 8 karakter" required>
                            <button type="button" class="toggle-pass" onclick="togglePassword('regPass', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-6">
                        <label class="form-label" for="regPassConfirm">Konfirmasi Sandi <span class="text-danger">*</span></label>
                        <div class="input-group-custom">
                            <input type="password" name="password_confirmation" id="regPassConfirm" class="form-control-custom no-left-icon pe-4" placeholder="Ulangi kata sandi" required>
                            <button type="button" class="toggle-pass" onclick="togglePassword('regPassConfirm', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="agree_terms" id="agreeTerms" value="1" {{ old('agree_terms') ? 'checked' : '' }} required>
                    <label class="form-check-label text-muted" for="agreeTerms" style="font-size: 0.76rem;">
                        Saya menyatakan data yang diisi benar dan menyetujui ketentuan layanan.
                    </label>
                </div>

                <button type="submit" class="btn-emerald w-100">
                    <i class="bi bi-person-plus me-1"></i> Daftar Sekarang
                </button>
            </form>
        </div>

        <div class="mt-3 text-center">
            <p class="mb-1" style="font-size: 0.82rem; color: var(--text-muted);">
                Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color: var(--primary);">Masuk di sini</a>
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

    document.getElementById('regNik')?.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 16);
    });
</script>
</body>
</html>
