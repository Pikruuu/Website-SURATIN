(function () {
  "use strict";

  class User {
    #id;
    #nama;
    #nik;
    #email;
    #password;
    #tglDaftar;

    constructor(id, nama, nik, email, password, tglDaftar) {
      if (this.constructor === User) {
        throw new Error("class User tidak bisa dibuat langsung");
      }
      this.#id = id;
      this.#nama = nama;
      this.#nik = nik;
      this.#email = email;
      this.#password = password;
      this.#tglDaftar = tglDaftar;
    }

    getId() { return this.#id; }
    getNama() { return this.#nama; }
    getNik() { return this.#nik; }
    getEmail() { return this.#email; }
    getTglDaftar() { return this.#tglDaftar; }

    setNama(nama) { this.#nama = nama; }
    setNik(nik) { this.#nik = nik; }
    setEmail(email) { this.#email = email; }
    setPassword(password) { this.#password = password; }

    getInisial() {
      var kata = this.#nama.split(" ");
      var inisial = kata[0] ? kata[0].charAt(0) : "";
      if (kata.length > 1) inisial += kata[1].charAt(0);
      return inisial.toUpperCase();
    }

    getPengajuan() { return 0; }
    getRole() { return ""; }
    getMenu() { return []; }
  }

  class Warga extends User {
    #pengajuan;

    constructor(id, nama, nik, email, password, tglDaftar, pengajuan) {
      super(id, nama, nik, email, password, tglDaftar);
      this.#pengajuan = pengajuan || 0;
    }

    getPengajuan() { return this.#pengajuan; }
    getRole() { return "warga"; }
    getMenu() { return ["Dashboard Warga", "Ajukan Surat", "Lacak Surat", "Riwayat Pengajuan"]; }
  }

  class Petugas extends User {
    getRole() { return "petugas"; }
    getMenu() { return ["Dashboard Petugas", "Verifikasi Surat", "Arsip Surat"]; }
  }

  class KepalaDesa extends User {
    getRole() { return "kades"; }
    getMenu() { return ["Dashboard Kades", "Persetujuan Surat"]; }
  }

  class Admin extends User {
    getRole() { return "admin"; }
    getMenu() { return ["Dashboard Admin", "Arsip Surat", "Laporan Surat", "Manajemen Pengguna"]; }
  }

  class ManajemenPengguna {
    #listUser = [];
    #counter = 0;

    buatUser(role, data, id) {
      if (id == null) {
        this.#counter++;
        id = "USR" + this.#counter;
      }
      if (role === "warga") {
        return new Warga(id, data.nama, data.nik, data.email, data.password, data.tgl, data.pengajuan);
      } else if (role === "petugas") {
        return new Petugas(id, data.nama, data.nik, data.email, data.password, data.tgl);
      } else if (role === "kades") {
        return new KepalaDesa(id, data.nama, data.nik, data.email, data.password, data.tgl);
      }
      return new Admin(id, data.nama, data.nik, data.email, data.password, data.tgl);
    }

    tambahUser(user) { this.#listUser.push(user); }

    editUser(id, data) {
      var user = this.getUserById(id);
      if (!user) return;

      if (user.getRole() !== data.role) {
        var userBaru = this.buatUser(data.role, {
          nama: data.nama,
          nik: data.nik,
          email: data.email,
          password: "kelurahan123",
          tgl: user.getTglDaftar(),
          pengajuan: user.getPengajuan()
        }, id);
        var index = this.#listUser.indexOf(user);
        this.#listUser[index] = userBaru;
      } else {
        user.setNama(data.nama);
        user.setNik(data.nik);
        user.setEmail(data.email);
      }
    }

    hapusUser(id) {
      for (var i = 0; i < this.#listUser.length; i++) {
        if (this.#listUser[i].getId() === id) {
          this.#listUser.splice(i, 1);
          break;
        }
      }
    }

    resetPassword(id) {
      var user = this.getUserById(id);
      if (user) user.setPassword("kelurahan123");
    }

    getUserById(id) {
      for (var i = 0; i < this.#listUser.length; i++) {
        if (this.#listUser[i].getId() === id) return this.#listUser[i];
      }
      return null;
    }

    cariUser(keyword) {
      keyword = keyword.toLowerCase();
      var hasil = [];
      for (var i = 0; i < this.#listUser.length; i++) {
        var u = this.#listUser[i];
        if (u.getNama().toLowerCase().includes(keyword) ||
            u.getEmail().toLowerCase().includes(keyword) ||
            u.getNik().includes(keyword)) {
          hasil.push(u);
        }
      }
      return hasil;
    }

    hitungRole(role) {
      var jumlah = 0;
      for (var i = 0; i < this.#listUser.length; i++) {
        if (this.#listUser[i].getRole() === role) jumlah++;
      }
      return jumlah;
    }

    getSemuaUser() { return this.#listUser; }

    cekEmail(email, idSendiri) {
      for (var i = 0; i < this.#listUser.length; i++) {
        var u = this.#listUser[i];
        if (u.getEmail() === email && u.getId() !== idSendiri) return true;
      }
      return false;
    }
  }

  var manajemen = new ManajemenPengguna();
  var idLogin = "USR7";

  var dummy = [
    ["warga", "Agus Pratama", "3201010101010006", "agus.pratama@mail.com", "2026-02-16", 5],
    ["petugas", "Andi Saputra", "3201010101010008", "andi.saputra@kelurahan.go.id", "2025-06-01", 0],
    ["warga", "Budi Santoso", "3201010101010001", "budi.santoso@mail.com", "2025-09-09", 5],
    ["warga", "Dewi Lestari", "3201010101010005", "dewi.lestari@mail.com", "2026-01-07", 5],
    ["kades", "H. Ahmad Wijaya", "3201010101010003", "ahmad.wijaya@kelurahan.go.id", "2024-05-17", 0],
    ["warga", "Nur Halimah", "3201010101010007", "nur.halimah@mail.com", "2026-04-17", 5],
    ["admin", "Rina Kartika", "3201010101010004", "rina.kartika@kelurahan.go.id", "2024-08-25", 0],
    ["petugas", "Siti Aminah", "3201010101010002", "siti.aminah@kelurahan.go.id", "2024-12-03", 0]
  ];

  dummy.forEach(function (d) {
    manajemen.tambahUser(manajemen.buatUser(d[0], {
      nama: d[1],
      nik: d[2],
      email: d[3],
      password: "kelurahan123",
      tgl: new Date(d[4]),
      pengajuan: d[5]
    }));
  });

  var tabel = document.getElementById("tabel-user");
  var inputCari = document.getElementById("cari");
  var form = document.getElementById("form-user");
  var pesanError = document.getElementById("error-form");
  var modalForm = new bootstrap.Modal(document.getElementById("modal-form"));
  var modalKonfirmasi = new bootstrap.Modal(document.getElementById("modal-konfirmasi"));

  var filterRole = "semua";
  var idEdit = null;
  var aksiKonfirmasi = null;

  var namaRole = {
    warga: "Warga",
    petugas: "Petugas Kelurahan",
    kades: "Kepala Desa",
    admin: "Admin Sistem"
  };

  var ikonRole = {
    warga: "bi-person",
    petugas: "bi-clipboard-check",
    kades: "bi-shield-check",
    admin: "bi-shield-lock"
  };

  var namaBulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

  function $(id) { return document.getElementById(id); }

  function escapeHtml(s) {
    return String(s == null ? "" : s)
      .replace(/&/g, "&amp;").replace(/</g, "&lt;")
      .replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#39;");
  }

  function formatTanggal(tgl) {
    return tgl.getDate() + " " + namaBulan[tgl.getMonth()] + " " + tgl.getFullYear();
  }

  function toast(title, message, variant) {
    var container = $("toastContainer");
    if (!container) return;
    var bg = variant === "destructive" ? "bg-danger text-white" : variant === "success" ? "bg-success text-white" : "bg-dark text-white";
    var icon = variant === "destructive" ? "bi-exclamation-triangle" : variant === "success" ? "bi-check-circle" : "bi-info-circle";
    var html =
      '<div class="toast align-items-center ' + bg + ' border-0" role="alert">' +
        '<div class="d-flex">' +
          '<div class="toast-body">' +
            '<i class="bi ' + icon + ' me-2"></i><strong>' + escapeHtml(title) + '</strong>' +
            (message ? '<div class="small opacity-90">' + escapeHtml(message) + '</div>' : '') +
          '</div>' +
          '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>' +
        '</div>' +
      '</div>';
    container.insertAdjacentHTML("beforeend", html);
    var toastEl = container.lastElementChild;
    var bs = new bootstrap.Toast(toastEl, { delay: 3000 });
    bs.show();
    toastEl.addEventListener("hidden.bs.toast", function () { toastEl.remove(); });
  }

  function tampilTabel() {
    var data = manajemen.cariUser(inputCari.value);

    if (filterRole !== "semua") {
      data = data.filter(function (u) { return u.getRole() === filterRole; });
    }

    data.sort(function (a, b) { return a.getNama().localeCompare(b.getNama()); });

    var isi = "";

    for (var i = 0; i < data.length; i++) {
      var u = data[i];
      var role = u.getRole();

      var btnHapus = '<button type="button" class="action-btn danger" title="Hapus" data-aksi="hapus" data-id="' + u.getId() + '"><i class="bi bi-trash3"></i></button>';
      if (u.getId() === idLogin) {
        btnHapus = '<button type="button" class="action-btn locked" title="Akun sendiri tidak bisa dihapus" disabled><i class="bi bi-shield-lock"></i></button>';
      }

      isi += "<tr>";
      isi += '<td><div class="person-cell"><span class="person-avatar">' + escapeHtml(u.getInisial()) + '</span><div><span class="person-name">' + escapeHtml(u.getNama()) + '</span><span class="person-sub">' + escapeHtml(u.getNik()) + "</span></div></div></td>";
      isi += "<td>" + escapeHtml(u.getEmail()) + "</td>";
      isi += '<td><span class="role-badge ' + role + '"><i class="bi ' + ikonRole[role] + '"></i>' + namaRole[role] + "</span></td>";
      isi += "<td>" + u.getPengajuan() + " pengajuan</td>";
      isi += "<td>" + formatTanggal(u.getTglDaftar()) + "</td>";
      isi += '<td class="cell-right"><div class="action-btns">';
      isi += '<button type="button" class="action-btn" title="Edit" data-aksi="edit" data-id="' + u.getId() + '"><i class="bi bi-pencil"></i></button>';
      isi += '<button type="button" class="action-btn" title="Reset kata sandi" data-aksi="reset" data-id="' + u.getId() + '"><i class="bi bi-key"></i></button>';
      isi += btnHapus;
      isi += "</div></td>";
      isi += "</tr>";
    }

    if (data.length === 0) {
      isi = '<tr><td colspan="6" class="table-empty">Pengguna tidak ditemukan</td></tr>';
    }

    tabel.innerHTML = isi;
    $("jumlah-tampil").textContent = "Menampilkan " + data.length + " pengguna";
    updateStatistik();
  }

  function updateStatistik() {
    var total = manajemen.getSemuaUser().length;
    var warga = manajemen.hitungRole("warga");
    var petugas = manajemen.hitungRole("petugas");
    var kades = manajemen.hitungRole("kades");
    var admin = manajemen.hitungRole("admin");

    $("statTotal").textContent = total;
    $("statWarga").textContent = warga;
    $("statPetugas").textContent = petugas;
    $("statPejabat").textContent = kades + admin;

    $("chip-semua").textContent = total;
    $("chip-warga").textContent = warga;
    $("chip-petugas").textContent = petugas;
    $("chip-kades").textContent = kades;
    $("chip-admin").textContent = admin;
  }

  function bukaTambah() {
    idEdit = null;
    form.reset();
    pesanError.textContent = "";
    $("judul-form").innerHTML = '<i class="bi bi-person-plus"></i> Tambah Pengguna';
    $("field-password").style.display = "";
    modalForm.show();
  }

  function bukaEdit(id) {
    var user = manajemen.getUserById(id);
    if (!user) return;
    idEdit = id;
    pesanError.textContent = "";
    $("judul-form").innerHTML = '<i class="bi bi-pencil-square"></i> Edit Pengguna';
    $("input-nama").value = user.getNama();
    $("input-nik").value = user.getNik();
    $("input-email").value = user.getEmail();
    $("input-role").value = user.getRole();
    $("field-password").style.display = "none";
    modalForm.show();
  }

  function konfirmasi(judul, pesan, teksTombol, aksi) {
    $("judul-konfirmasi").innerHTML = '<i class="bi bi-exclamation-triangle"></i> ' + escapeHtml(judul);
    $("pesan-konfirmasi").textContent = pesan;
    $("btn-konfirmasi").textContent = teksTombol;
    aksiKonfirmasi = aksi;
    modalKonfirmasi.show();
  }

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    var nama = $("input-nama").value.trim();
    var nik = $("input-nik").value.trim();
    var email = $("input-email").value.trim();
    var role = $("input-role").value;
    var password = $("input-password").value;

    if (nama.length < 3) {
      pesanError.textContent = "Nama minimal 3 huruf";
      return;
    }
    if (nik.length !== 16 || isNaN(nik)) {
      pesanError.textContent = "NIK harus 16 digit angka";
      return;
    }
    if (!email.includes("@") || !email.includes(".")) {
      pesanError.textContent = "Format email salah";
      return;
    }
    if (manajemen.cekEmail(email, idEdit)) {
      pesanError.textContent = "Email sudah dipakai";
      return;
    }
    if (idEdit == null && password.length < 6) {
      pesanError.textContent = "Kata sandi minimal 6 karakter";
      return;
    }

    var data = {
      nama: nama,
      nik: nik,
      email: email,
      role: role,
      password: password,
      tgl: new Date(),
      pengajuan: 0
    };

    if (idEdit == null) {
      manajemen.tambahUser(manajemen.buatUser(role, data));
      toast("Pengguna ditambahkan", nama + " berhasil dibuat.", "success");
    } else {
      manajemen.editUser(idEdit, data);
      toast("Perubahan disimpan", "Data " + nama + " berhasil diubah.", "success");
    }

    modalForm.hide();
    tampilTabel();
  });

  $("btn-konfirmasi").addEventListener("click", function () {
    if (typeof aksiKonfirmasi === "function") aksiKonfirmasi();
    modalKonfirmasi.hide();
    tampilTabel();
  });

  tabel.addEventListener("click", function (e) {
    var tombol = e.target.closest("[data-aksi]");
    if (!tombol) return;
    e.preventDefault();

    var aksi = tombol.getAttribute("data-aksi");
    var user = manajemen.getUserById(tombol.getAttribute("data-id"));
    if (!user) return;

    if (aksi === "edit") {
      bukaEdit(user.getId());
    } else if (aksi === "reset") {
      konfirmasi("Reset Kata Sandi?", "Kata sandi " + user.getNama() + " akan direset menjadi kelurahan123.", "Ya, Reset", function () {
        manajemen.resetPassword(user.getId());
        toast("Kata sandi direset", "Kata sandi " + user.getNama() + " berhasil direset.", "success");
      });
    } else if (aksi === "hapus") {
      konfirmasi("Hapus Pengguna?", "Akun " + user.getNama() + " akan dihapus permanen.", "Ya, Hapus", function () {
        manajemen.hapusUser(user.getId());
        toast("Pengguna dihapus", "Akun " + user.getNama() + " telah dihapus.", "destructive");
      });
    }
  });

  var tombolTambah = document.querySelectorAll(".btn-tambah");
  for (var i = 0; i < tombolTambah.length; i++) {
    tombolTambah[i].addEventListener("click", function (e) {
      e.preventDefault();
      bukaTambah();
    });
  }

  var chips = document.querySelectorAll(".chip-btn");
  for (var j = 0; j < chips.length; j++) {
    chips[j].addEventListener("click", function () {
      var aktif = document.querySelector(".chip-btn.active");
      if (aktif) aktif.classList.remove("active");
      this.classList.add("active");
      filterRole = this.getAttribute("data-role");
      tampilTabel();
    });
  }

  inputCari.addEventListener("input", tampilTabel);

  function openDrawer() {
    $("sidebar").classList.add("show");
    $("drawerBackdrop").classList.add("show");
  }
  function closeDrawer() {
    $("sidebar").classList.remove("show");
    $("drawerBackdrop").classList.remove("show");
  }

  var btnOpen = $("btnOpenDrawer");
  if (btnOpen) btnOpen.addEventListener("click", openDrawer);
  var backdrop = $("drawerBackdrop");
  if (backdrop) backdrop.addEventListener("click", closeDrawer);
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") closeDrawer();
  });

  tampilTabel();
})();
