<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ajukan Surat — SURATIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/ajukan-surat.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/unified-sidebar.css') }}" />
  </head>
  <body class="has-sr-sidebar page-warga-sub">
    @include('components.sidebar', ['active' => 'warga-ajukan'])
    <div class="sr-layout-main">
    <header class="topbar">
      <div class="brand">
        <div class="breadcrumb">SURATIN / Ajukan Surat</div>
        <h1>Ajukan Surat</h1>
        <p>Isi formulir pengajuan dan unggah berkas pendukung.</p>
      </div>
      <div class="top-actions">
        <a href="{{ route('profil.index') }}" class="user-profile text-decoration-none text-dark">
          <span class="avatar">{{ $user->initials }}</span>
          <div><b>{{ $user->name }}</b><small>{{ $user->role_label }}</small></div>
        </a>
      </div>
    </header>

    <main class="container">
      <div class="top-action-row">
        <a href="{{ route('warga.dashboard') }}" class="back-button">Dashboard</a>
        <a href="{{ route('warga.lacak') }}" class="back-button" style="margin-left:8px;">Lacak Surat</a>
      </div>

      @include('partials.flash')

      <div class="content-grid">
        <section class="form-card">
          <div class="form-heading">
            <div>
              <h2>
                <span class="heading-symbol">＋</span> Formulir Pengajuan Surat
              </h2>
              <p>
                Lengkapi data dan unggah berkas pendukung. Tanda
                <em>*</em> wajib diisi.
              </p>
            </div>
            <span class="secure-label">Data aman</span>
          </div>

          <form id="submissionForm" method="POST" action="{{ route('warga.ajukan.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group full-width">
              <label for="jenisSurat">Jenis Surat <em>*</em></label>
              <select id="jenisSurat" name="jenis_surat_id" required>
                <option value="">— Pilih jenis surat —</option>
                @foreach ($jenisSuratList as $jenis)
                  <option
                    value="{{ $jenis->id }}"
                    data-persyaratan="{{ $jenis->persyaratan }}"
                    {{ (string) old('jenis_surat_id', $selectedJenis) === (string) $jenis->id ? 'selected' : '' }}
                  >
                    {{ $jenis->nama }}
                  </option>
                @endforeach
              </select>
            </div>

            <h3 class="section-heading">DATA PEMOHON</h3>
            <div class="form-grid">
              <div class="form-group">
                <label for="nama">Nama Lengkap <em>*</em></label>
                <input id="nama" name="nama_pemohon" type="text" value="{{ old('nama_pemohon', $user->name) }}" required />
              </div>
              <div class="form-group">
                <label for="nik">NIK <em>*</em></label>
                <input
                  id="nik"
                  name="nik_pemohon"
                  type="text"
                  value="{{ old('nik_pemohon', $user->nik) }}"
                  maxlength="16"
                  inputmode="numeric"
                  required
                />
              </div>
              <div class="form-group full-width">
                <label for="alamat">Alamat Domisili <em>*</em></label>
                <textarea id="alamat" name="alamat_pemohon" rows="3" required>{{ old('alamat_pemohon', $user->address) }}</textarea>
              </div>
              <div class="form-group">
                <label for="telepon">No. Handphone <em>*</em></label>
                <input
                  id="telepon"
                  name="telepon_pemohon"
                  type="tel"
                  value="{{ old('telepon_pemohon', $user->phone) }}"
                  required
                />
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input id="email" name="email_pemohon" type="email" value="{{ old('email_pemohon', $user->email) }}" />
              </div>
              <div class="form-group full-width">
                <label for="keperluan">Keperluan Pengajuan</label>
                <input id="keperluan" name="keperluan" type="text" value="{{ old('keperluan') }}" placeholder="Contoh: Administrasi melamar pekerjaan, pengajuan beasiswa, dll." />
              </div>
            </div>

            <h3 class="section-heading upload-heading">BERKAS PENDUKUNG</h3>
            <label class="upload-area" for="berkas">
              <span class="upload-symbol">+</span>
              <b id="uploadText">Klik atau seret berkas utama ke sini (wajib)</b>
              <small>PDF, JPG, atau PNG · maks. 5 MB</small>
              <input
                type="file"
                name="berkas"
                id="berkas"
                accept=".pdf,.jpg,.jpeg,.png"
                required
              />
            </label>

            <div class="form-group full-width" style="margin-top: 10px;">
              <label for="berkasTambahan">Berkas Tambahan (Opsional — dapat pilih lebih dari 1)</label>
              <input type="file" id="berkasTambahan" name="berkas_tambahan[]" accept=".pdf,.jpg,.jpeg,.png" multiple />
            </div>

            <label class="agreement">
              <input type="checkbox" name="pernyataan" value="1" {{ old('pernyataan') ? 'checked' : '' }} required />
              <span>Saya menyatakan seluruh data dan dokumen yang saya lampirkan adalah benar dan dapat dipertanggungjawabkan.</span>
            </label>
            <div class="form-actions">
              <a href="{{ route('warga.dashboard') }}" class="button button-light">Batal</a>
              <button type="reset" class="button button-outline">
                ↻ &nbsp; Reset
              </button>
              <button type="submit" class="button button-primary">Kirim Pengajuan</button>
            </div>
          </form>
        </section>

        <aside class="sidebar">
          <section class="info-card">
            <span class="info-icon">ⓘ</span>
            <h3>Persyaratan Surat</h3>
            <p id="requirementText" style="white-space: pre-line;">
              Pilih jenis surat terlebih dahulu. Detail persyaratan dan dokumen pendukung akan tampil di sini.
            </p>
          </section>

          <section class="flow-card">
            <h2>Alur Pengajuan</h2>
            <ol class="timeline">
              <li>
                <span class="step-icon">1</span>
                <div>
                  <b>1. Isi formulir</b>
                  <small>Lengkapi data &amp; unggah berkas</small>
                </div>
              </li>
              <li>
                <span class="step-icon">2</span>
                <div>
                  <b>2. Verifikasi petugas</b>
                  <small>Berkas diperiksa kelengkapannya</small>
                </div>
              </li>
              <li>
                <span class="step-icon">3</span>
                <div>
                  <b>3. Persetujuan Kades</b>
                  <small>Pengesahan &amp; tanda tangan digital</small>
                </div>
              </li>
              <li>
                <span class="step-icon">4</span>
                <div>
                  <b>4. Surat selesai</b><small>Unduh dokumen final</small>
                </div>
              </li>
            </ol>
            <div class="warning">
              <span>!</span>
              <p>
                Pastikan berkas terbaca jelas. Berkas buram dapat menyebabkan penolakan.
              </p>
            </div>
          </section>
        </aside>
      </div>
    </main>

    <footer>
      <span>SURATIN · {{ config('suratin.kelurahan') }}</span>
      <span>Terhubung ke basis data Laravel</span>
    </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      const jenisSurat = document.getElementById("jenisSurat");
      const requirementText = document.getElementById("requirementText");
      const defaultRequirement =
        "Pilih jenis surat terlebih dahulu. Detail persyaratan dan dokumen pendukung akan tampil di sini.";

      function syncRequirements() {
        const option = jenisSurat.options[jenisSurat.selectedIndex];
        const req = option ? option.getAttribute("data-persyaratan") : "";
        requirementText.textContent = req || defaultRequirement;
      }

      jenisSurat.addEventListener("change", syncRequirements);
      syncRequirements();

      const fileInput = document.getElementById("berkas");
      const uploadText = document.getElementById("uploadText");
      const maxFileSize = 5 * 1024 * 1024;
      const allowedExtensions = ["pdf", "jpg", "jpeg", "png"];

      fileInput.addEventListener("change", function () {
        const file = fileInput.files[0];
        if (!file) {
          uploadText.textContent = "Klik atau seret berkas utama ke sini (wajib)";
          return;
        }
        const extension = file.name.split(".").pop().toLowerCase();
        if (!allowedExtensions.includes(extension)) {
          alert("Format berkas harus PDF, JPG, JPEG, atau PNG.");
          fileInput.value = "";
          uploadText.textContent = "Klik atau seret berkas utama ke sini (wajib)";
          return;
        }
        if (file.size > maxFileSize) {
          alert("Ukuran file maksimal 5 MB.");
          fileInput.value = "";
          uploadText.textContent = "Klik atau seret berkas utama ke sini (wajib)";
          return;
        }
        uploadText.textContent = file.name;
      });

      const nikInput = document.getElementById("nik");
      nikInput.addEventListener("input", function () {
        nikInput.value = nikInput.value.replace(/\D/g, "").slice(0, 16);
        nikInput.setCustomValidity(nikInput.value.length === 16 ? "" : "NIK harus terdiri dari 16 digit.");
      });

      const submissionForm = document.getElementById("submissionForm");
      submissionForm.addEventListener("submit", function (event) {
        if (nikInput.value.length !== 16) {
          nikInput.setCustomValidity("NIK harus terdiri dari 16 digit.");
        } else {
          nikInput.setCustomValidity("");
        }
        if (!submissionForm.checkValidity()) {
          event.preventDefault();
          submissionForm.reportValidity();
        }
      });

      submissionForm.addEventListener("reset", function () {
        setTimeout(function () {
          syncRequirements();
          uploadText.textContent = "Klik atau seret berkas utama ke sini (wajib)";
          nikInput.setCustomValidity("");
        }, 0);
      });
    </script>
  </body>
</html>
