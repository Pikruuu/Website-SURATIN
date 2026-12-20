(function () {
  "use strict";

  var meta = window.SURATIN_USERS_META || {};
  var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";
  var users = Array.isArray(window.SURATIN_USERS) ? window.SURATIN_USERS : [];
  var currentUserId = meta.currentUserId;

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

  function $(id) { return document.getElementById(id); }

  function escapeHtml(s) {
    return String(s == null ? "" : s)
      .replace(/&/g, "&amp;").replace(/</g, "&lt;")
      .replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#39;");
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
    var bs = new bootstrap.Toast(toastEl, { delay: 3200 });
    bs.show();
    toastEl.addEventListener("hidden.bs.toast", function () { toastEl.remove(); });
  }

  function tampilTabel() {
    var keyword = (inputCari.value || "").toLowerCase().trim();
    var data = users.filter(function (u) {
      var matchRole = filterRole === "semua" || u.role === filterRole;
      var matchQ = !keyword ||
        u.nama.toLowerCase().includes(keyword) ||
        u.email.toLowerCase().includes(keyword) ||
        String(u.nik).includes(keyword);
      return matchRole && matchQ;
    });

    data.sort(function (a, b) { return a.nama.localeCompare(b.nama, "id"); });

    var isi = "";
    data.forEach(function (u) {
      var btnHapus = '<button type="button" class="action-btn danger" title="Hapus" data-aksi="hapus" data-id="' + u.id + '"><i class="bi bi-trash3"></i></button>';
      if (Number(u.id) === Number(currentUserId)) {
        btnHapus = '<button type="button" class="action-btn locked" title="Akun sendiri tidak bisa dihapus" disabled><i class="bi bi-shield-lock"></i></button>';
      }

      isi += "<tr>";
      isi += '<td><div class="person-cell"><span class="person-avatar">' + escapeHtml(u.initials) + '</span><div><span class="person-name">' + escapeHtml(u.nama) + '</span><span class="person-sub">' + escapeHtml(u.nik) + "</span></div></div></td>";
      isi += "<td>" + escapeHtml(u.email) + "</td>";
      isi += '<td><span class="role-badge ' + escapeHtml(u.role) + '"><i class="bi ' + escapeHtml(ikonRole[u.role] || "bi-person") + '"></i>' + escapeHtml(namaRole[u.role] || u.role) + "</span></td>";
      isi += "<td>" + u.pengajuan + " pengajuan</td>";
      isi += "<td>" + escapeHtml(u.tglDaftar) + "</td>";
      isi += '<td class="cell-right"><div class="action-btns">';
      isi += '<button type="button" class="action-btn" title="Edit" data-aksi="edit" data-id="' + u.id + '"><i class="bi bi-pencil"></i></button>';
      isi += '<button type="button" class="action-btn" title="Reset kata sandi" data-aksi="reset" data-id="' + u.id + '"><i class="bi bi-key"></i></button>';
      isi += btnHapus;
      isi += "</div></td>";
      isi += "</tr>";
    });

    if (data.length === 0) {
      isi = '<tr><td colspan="6" class="table-empty">Pengguna tidak ditemukan</td></tr>';
    }

    tabel.innerHTML = isi;
    $("jumlah-tampil").textContent = "Menampilkan " + data.length + " pengguna";
    updateStatistik();
  }

  function updateStatistik() {
    var total = users.length;
    var warga = users.filter(function (u) { return u.role === "warga"; }).length;
    var petugas = users.filter(function (u) { return u.role === "petugas"; }).length;
    var kades = users.filter(function (u) { return u.role === "kades"; }).length;
    var admin = users.filter(function (u) { return u.role === "admin"; }).length;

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

  function getUserById(id) {
    return users.find(function (u) { return Number(u.id) === Number(id); }) || null;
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
    var user = getUserById(id);
    if (!user) return;
    idEdit = user.id;
    pesanError.textContent = "";
    $("judul-form").innerHTML = '<i class="bi bi-pencil-square"></i> Edit Pengguna';
    $("input-nama").value = user.nama;
    $("input-nik").value = user.nik === "-" ? "" : user.nik;
    $("input-email").value = user.email;
    $("input-role").value = user.role;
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

  form.addEventListener("submit", async function (e) {
    e.preventDefault();
    pesanError.textContent = "";

    var payload = {
      name: $("input-nama").value.trim(),
      nik: $("input-nik").value.trim(),
      email: $("input-email").value.trim(),
      role: $("input-role").value
    };
    if (idEdit == null) {
      payload.password = $("input-password").value;
    }

    var url = idEdit == null ? meta.storeUrl : meta.baseUrl + "/" + idEdit;
    var method = idEdit == null ? "POST" : "PUT";

    try {
      var res = await fetch(url, {
        method: method,
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": csrf,
          Accept: "application/json"
        },
        body: JSON.stringify(payload)
      });
      var json = await res.json();
      if (!res.ok) {
        var firstErr = json.message || "Validasi gagal.";
        if (json.errors) {
          var key = Object.keys(json.errors)[0];
          if (key && json.errors[key][0]) firstErr = json.errors[key][0];
        }
        pesanError.textContent = firstErr;
        return;
      }

      if (idEdit == null) {
        users.push(json.data);
        toast("Pengguna ditambahkan", json.message, "success");
      } else {
        var idx = users.findIndex(function (u) { return Number(u.id) === Number(idEdit); });
        if (idx >= 0) users[idx] = json.data;
        toast("Perubahan disimpan", json.message, "success");
      }
      modalForm.hide();
      tampilTabel();
    } catch (err) {
      pesanError.textContent = err.message;
    }
  });

  $("btn-konfirmasi").addEventListener("click", async function () {
    if (typeof aksiKonfirmasi === "function") {
      await aksiKonfirmasi();
    }
    modalKonfirmasi.hide();
    tampilTabel();
  });

  tabel.addEventListener("click", function (e) {
    var tombol = e.target.closest("[data-aksi]");
    if (!tombol) return;
    e.preventDefault();

    var aksi = tombol.getAttribute("data-aksi");
    var user = getUserById(tombol.getAttribute("data-id"));
    if (!user) return;

    if (aksi === "edit") {
      bukaEdit(user.id);
    } else if (aksi === "reset") {
      konfirmasi(
        "Reset Kata Sandi?",
        "Kata sandi " + user.nama + " akan direset menjadi " + (meta.defaultResetPassword || "kelurahan123") + ".",
        "Ya, Reset",
        async function () {
          var res = await fetch(meta.baseUrl + "/" + user.id + "/reset-password", {
            method: "POST",
            headers: { "X-CSRF-TOKEN": csrf, Accept: "application/json" }
          });
          var json = await res.json();
          if (!res.ok) {
            toast("Gagal", json.message || "Gagal mereset kata sandi.", "destructive");
            return;
          }
          toast("Kata sandi direset", json.message, "success");
        }
      );
    } else if (aksi === "hapus") {
      konfirmasi(
        "Hapus Pengguna?",
        "Akun " + user.nama + " akan dihapus permanen.",
        "Ya, Hapus",
        async function () {
          var res = await fetch(meta.baseUrl + "/" + user.id, {
            method: "DELETE",
            headers: { "X-CSRF-TOKEN": csrf, Accept: "application/json" }
          });
          var json = await res.json();
          if (!res.ok) {
            toast("Gagal", json.message || "Gagal menghapus pengguna.", "destructive");
            return;
          }
          users = users.filter(function (u) { return Number(u.id) !== Number(user.id); });
          toast("Pengguna dihapus", json.message, "destructive");
        }
      );
    }
  });

  document.querySelectorAll(".btn-tambah").forEach(function (btn) {
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      bukaTambah();
    });
  });

  document.querySelectorAll(".chip-btn").forEach(function (chip) {
    chip.addEventListener("click", function () {
      var aktif = document.querySelector(".chip-btn.active");
      if (aktif) aktif.classList.remove("active");
      this.classList.add("active");
      filterRole = this.getAttribute("data-role");
      tampilTabel();
    });
  });

  inputCari.addEventListener("input", tampilTabel);
  $("input-nik")?.addEventListener("input", function () {
    this.value = this.value.replace(/\D/g, "").slice(0, 16);
  });

  function openDrawer() {
    $("sidebar")?.classList.add("show");
    $("drawerBackdrop")?.classList.add("show");
  }
  function closeDrawer() {
    $("sidebar")?.classList.remove("show");
    $("drawerBackdrop")?.classList.remove("show");
  }

  $("btnOpenDrawer")?.addEventListener("click", openDrawer);
  $("drawerBackdrop")?.addEventListener("click", closeDrawer);
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") closeDrawer();
  });

  tampilTabel();
})();
