(function () {
  "use strict";

  var ARSIP_SEED = [
    { id: "s1", archiveCode: "SRT-2026-0018", letterNumber: "470/007/KEL-SKM/X/2026", jenis: "Pengajuan Kartu Keluarga", pemohon: "Dewi Lestari", nikPemohon: "3201010202030001", tanggalTerbitLabel: "10 Oktober 2026", retensiLabel: "10 Okt 2036", tahunTersisa: 10, diverifikasiOleh: "Siti Aminah", disetujuiOleh: "H. Ahmad Wijaya" },
    { id: "s2", archiveCode: "SRT-2026-0019", letterNumber: "470/008/KEL-SKM/IX/2026", jenis: "Pengajuan Kartu Tanda Penduduk", pemohon: "Agus Pratama", nikPemohon: "3201010304050002", tanggalTerbitLabel: "25 September 2026", retensiLabel: "25 Sep 2036", tahunTersisa: 10, diverifikasiOleh: "Siti Aminah", disetujuiOleh: "H. Ahmad Wijaya" },
    { id: "s3", archiveCode: "SRT-2026-0002", letterNumber: "470/009/KEL-SKM/IX/2026", jenis: "Pengajuan Akta Kelahiran", pemohon: "Budi Santoso", nikPemohon: "3201010506070003", tanggalTerbitLabel: "10 September 2026", retensiLabel: "10 Sep 2036", tahunTersisa: 10, diverifikasiOleh: "Siti Aminah", disetujuiOleh: "H. Ahmad Wijaya" },
    { id: "s4", archiveCode: "SRT-2026-0013", letterNumber: "470/003/KEL-SKM/VIII/2026", jenis: "Pengajuan Kartu Keluarga", pemohon: "Nur Halimah", nikPemohon: "3201010809100004", tanggalTerbitLabel: "31 Agustus 2026", retensiLabel: "31 Agu 2036", tahunTersisa: 10, diverifikasiOleh: "Siti Aminah", disetujuiOleh: "H. Ahmad Wijaya" },
    { id: "s5", archiveCode: "SRT-2026-0014", letterNumber: "470/004/KEL-SKM/VIII/2026", jenis: "Pembaruan Kartu Keluarga", pemohon: "Dewi Lestari", nikPemohon: "3201010202030001", tanggalTerbitLabel: "16 Agustus 2026", retensiLabel: "16 Agu 2036", tahunTersisa: 10, diverifikasiOleh: "Siti Aminah", disetujuiOleh: "H. Ahmad Wijaya" },
    { id: "s6", archiveCode: "SRT-2026-0001", letterNumber: "470/001/KEL-SKM/VIII/2026", jenis: "Pengajuan Akta Kelahiran", pemohon: "Budi Santoso", nikPemohon: "3201010506070003", tanggalTerbitLabel: "1 Agustus 2026", retensiLabel: "1 Agu 2036", tahunTersisa: 10, diverifikasiOleh: "Siti Aminah", disetujuiOleh: "H. Ahmad Wijaya" },
    { id: "s7", archiveCode: "SRT-2026-0015", letterNumber: "470/005/KEL-SKM/VII/2026", jenis: "Pembaruan Kartu Tanda Penduduk", pemohon: "Agus Pratama", nikPemohon: "3201010304050002", tanggalTerbitLabel: "12 Juli 2026", retensiLabel: "12 Jul 2036", tahunTersisa: 10, diverifikasiOleh: "Siti Aminah", disetujuiOleh: "H. Ahmad Wijaya" },
    { id: "s8", archiveCode: "SRT-2026-0016", letterNumber: "470/006/KEL-SKM/VI/2026", jenis: "Pengajuan Kartu Tanda Penduduk", pemohon: "Nur Halimah", nikPemohon: "3201010809100004", tanggalTerbitLabel: "12 Juni 2026", retensiLabel: "12 Jun 2036", tahunTersisa: 10, diverifikasiOleh: "Siti Aminah", disetujuiOleh: "H. Ahmad Wijaya" }
  ];

  var state = {
    arsip: ARSIP_SEED.map(function (s) { return Object.assign({}, s); }),
    query: "",
    jenis: "semua",
    pendingDelete: null,
    pendingPreview: null
  };

  var JENIS_ICONS = {
    "Pengajuan Akta Kelahiran": "bi-award",
    "Pengajuan Kartu Keluarga": "bi-card-checklist",
    "Pengajuan Kartu Tanda Penduduk": "bi-person-vcard",
    "Pembaruan Kartu Keluarga": "bi-arrow-repeat",
    "Pembaruan Kartu Tanda Penduduk": "bi-arrow-clockwise"
  };
  var JENIS_TONES = {
    "Pengajuan Akta Kelahiran": "purple",
    "Pengajuan Kartu Keluarga": "green",
    "Pengajuan Kartu Tanda Penduduk": "blue",
    "Pembaruan Kartu Keluarga": "teal",
    "Pembaruan Kartu Tanda Penduduk": "orange"
  };
  var STAT_TILES = {
    green: "bg-green-tile",
    blue: "bg-blue-tile",
    orange: "bg-orange-tile",
    teal: "bg-teal-tile",
    purple: "bg-purple-tile"
  };

  function $(sel, root) { return (root || document).querySelector(sel); }
  function $all(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }
  function el(tag, attrs, children) {
    var node = document.createElement(tag);
    if (attrs) {
      Object.keys(attrs).forEach(function (k) {
        if (k === "className") node.className = attrs[k];
        else if (k === "innerHTML") node.innerHTML = attrs[k];
        else if (k.indexOf("data-") === 0) node.setAttribute(k, attrs[k]);
        else if (k === "onclick") node.addEventListener("click", attrs[k]);
        else node.setAttribute(k, attrs[k]);
      });
    }
    if (children) {
      if (!Array.isArray(children)) children = [children];
      children.forEach(function (c) {
        if (c == null) return;
        node.appendChild(typeof c === "string" ? document.createTextNode(c) : c);
      });
    }
    return node;
  }
  function escapeHtml(s) {
    if (s == null) return "";
    return String(s).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#39;");
  }

  function toast(title, message, variant) {
    var container = $("#toastContainer");
    if (!container) return;
    var bg = variant === "destructive" ? "bg-danger text-white" : variant === "success" ? "bg-success text-white" : "bg-dark text-white";
    var icon = variant === "destructive" ? "bi-exclamation-triangle" : variant === "success" ? "bi-check-circle" : "bi-info-circle";
    var html =
      '<div class="toast align-items-center ' + bg + ' border-0" role="alert">' +
        '<div class="d-flex">' +
          '<div class="toast-body">' +
            '<i class="bi ' + icon + ' me-2"></i>' +
            "<strong>" + escapeHtml(title) + "</strong>" +
            (message ? '<div class="small opacity-90">' + escapeHtml(message) + "</div>" : "") +
          "</div>" +
          '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>' +
        "</div>" +
      "</div>";
    container.insertAdjacentHTML("beforeend", html);
    var toastEl = container.lastElementChild;
    var bs = new bootstrap.Toast(toastEl, { delay: 3500 });
    bs.show();
    toastEl.addEventListener("hidden.bs.toast", function () { toastEl.remove(); });
  }

  function loadArsip() {
    var q = state.query.toLowerCase();
    var jenis = state.jenis;
    var filtered = state.arsip.filter(function (s) {
      var matchJenis = jenis === "semua" || s.jenis.indexOf(jenis) >= 0;
      var matchQ = !q ||
        s.archiveCode.toLowerCase().indexOf(q) >= 0 ||
        s.letterNumber.toLowerCase().indexOf(q) >= 0 ||
        s.pemohon.toLowerCase().indexOf(q) >= 0 ||
        s.jenis.toLowerCase().indexOf(q) >= 0;
      return matchJenis && matchQ;
    });
    renderArsip(filtered, filtered.length, state.arsip.length);
  }

  function renderArsip(surat, total, totalAll) {
    var grid = $("#arsipGrid");
    var countEl = $("#arsipCount");
    var totalEl = $("#arsipTotal");
    if (totalEl) totalEl.textContent = String(totalAll);
    if (countEl) countEl.textContent = total + " arsip";
    grid.innerHTML = "";
    if (surat.length === 0) {
      grid.appendChild(el("div", { className: "empty-state" }, [
        el("div", { className: "empty-icon", innerHTML: '<i class="bi bi-archive"></i>' }),
        el("p", { className: "fw-semibold mb-1" }, "Tidak ada surat ditemukan"),
        el("p", { className: "small text-muted mb-0" }, "Coba ubah kata kunci pencarian atau filter jenis surat.")
      ]));
      return;
    }
    surat.forEach(function (s) {
      grid.appendChild(buildLetterCard(s));
    });
  }

  function buildLetterCard(s) {
    var jenisKey = Object.keys(JENIS_ICONS).find(function (k) { return s.jenis.indexOf(k) >= 0; });
    var tone = JENIS_TONES[jenisKey] || "green";
    var icon = JENIS_ICONS[jenisKey] || "bi-archive";
    var card = el("div", { className: "letter-card" });

    var headText = el("div", {});
    headText.appendChild(el("h3", { className: "letter-title" }, s.jenis));
    headText.appendChild(el("p", { className: "letter-number" }, s.letterNumber));
    card.appendChild(headText);

    var meta = el("div", { className: "letter-meta" });
    meta.appendChild(buildMetaRow("bi-person", s.pemohon));
    meta.appendChild(buildMetaRow("bi-calendar3", s.tanggalTerbitLabel));
    var codeRow = el("div", { className: "letter-meta-row" });
    codeRow.innerHTML = '<i class="bi bi-file-earmark-text"></i><span class="letter-code-chip">' + escapeHtml(s.archiveCode) + "</span>";
    meta.appendChild(codeRow);
    card.appendChild(meta);

    var ret = el("div", { className: "letter-retention" });
    ret.innerHTML = '<i class="bi bi-archive"></i><span>Retensi berlaku hingga <strong>' + escapeHtml(s.retensiLabel) + "</strong> (" + s.tahunTersisa + " tahun lagi)</span>";
    card.appendChild(ret);

    var actions = el("div", { className: "letter-actions" });
    var btnPreview = el("button", { type: "button", className: "btn-pratinjau" });
    btnPreview.innerHTML = '<i class="bi bi-eye"></i> Pratinjau';
    btnPreview.addEventListener("click", function () { openPreview(s); });
    var btnDownload = el("button", { type: "button", className: "btn-unduh" });
    btnDownload.innerHTML = '<i class="bi bi-download"></i> Unduh';
    btnDownload.addEventListener("click", function () { downloadSurat(s); });
    actions.appendChild(btnPreview);
    actions.appendChild(btnDownload);
    card.appendChild(actions);

    return card;
  }

  function buildMetaRow(icon, text) {
    var row = el("div", { className: "letter-meta-row" });
    row.innerHTML = '<i class="bi ' + icon + '"></i><span>' + escapeHtml(text) + "</span>";
    return row;
  }

  function openPreview(s) {
    state.pendingPreview = s;
    var body = $("#previewBody");
    body.innerHTML = "";
    var wrap = el("div", { className: "surat-preview" });

    var kop = el("div", { className: "surat-kop" });
    var kopBrand = el("div", { className: "surat-kop-brand" });
    var kopBadge = el("div", { className: "surat-kop-badge", innerHTML: '<i class="bi bi-shield-check"></i>' });
    var kopText = el("div", null, [
      el("p", { className: "surat-kop-title" }, "Pemerintah Kelurahan Sukamaju"),
      el("p", { className: "surat-kop-sub" }, "Kecamatan Sukamaju · Kabupaten Sukamaju")
    ]);
    kopBrand.appendChild(kopBadge);
    kopBrand.appendChild(kopText);
    kop.appendChild(kopBrand);
    kop.appendChild(el("div", { className: "small", innerHTML: '<span class="letter-code-chip">' + escapeHtml(s.archiveCode) + "</span>" }));
    wrap.appendChild(kop);

    var bodyDiv = el("div", { className: "surat-body" });
    bodyDiv.appendChild(el("p", { className: "surat-type-label" }, "Surat"));
    bodyDiv.appendChild(el("p", { className: "surat-type" }, s.jenis));
    bodyDiv.appendChild(el("p", { className: "surat-nomor" }, "Nomor: " + s.letterNumber));
    var text = el("div", { className: "surat-text" });
    text.appendChild(el("p", null, "Yang bertanda tangan di bawah ini, Lurah Sukamaju, menerangkan bahwa:"));
    var data = el("div", { className: "surat-data" });
    data.appendChild(el("span", { className: "surat-data-label" }, "Nama"));
    data.appendChild(el("span", { className: "surat-data-val" }, s.pemohon));
    data.appendChild(el("span", { className: "surat-data-label" }, "NIK"));
    data.appendChild(el("span", { className: "surat-data-val" }, s.nikPemohon));
    data.appendChild(el("span", { className: "surat-data-label" }, "Tanggal Terbit"));
    data.appendChild(el("span", { className: "surat-data-val" }, s.tanggalTerbitLabel));
    text.appendChild(data);
    text.appendChild(el("p", { className: "text-muted fst-italic mt-2 small" }, "Surat ini berlaku untuk keperluan administrasi sesuai ketentuan yang berlaku."));
    bodyDiv.appendChild(text);

    var sig = el("div", { className: "surat-sig" });
    var leftSig = el("div", { className: "surat-sig-box", innerHTML: "<p class='text-muted'>Diverifikasi:</p><p class='fw-semibold'>" + escapeHtml(s.diverifikasiOleh) + "</p>" });
    var rightSig = el("div", { className: "surat-sig-box", innerHTML: "<p class='text-muted'>Menyetujui,</p>" });
    rightSig.appendChild(el("div", { className: "surat-sig-seal", innerHTML: '<i class="bi bi-shield-check"></i>' }));
    rightSig.appendChild(el("p", { className: "fw-semibold" }, s.disetujuiOleh));
    rightSig.appendChild(el("p", { className: "text-muted" }, "Kepala Desa"));
    sig.appendChild(leftSig);
    sig.appendChild(rightSig);
    bodyDiv.appendChild(sig);
    wrap.appendChild(bodyDiv);
    body.appendChild(wrap);

    var meta = el("div", { className: "preview-meta" });
    meta.appendChild(buildMetaChip("bi-hash", "Kode Arsip", s.archiveCode, true));
    meta.appendChild(buildMetaChip("bi-calendar3", "Tanggal Terbit", s.tanggalTerbitLabel, false));
    meta.appendChild(buildMetaChip("bi-person", "Pemohon", s.pemohon, false));
    meta.appendChild(buildMetaChip("bi-file-earmark-check", "Retensi Hingga", s.retensiLabel + " (" + s.tahunTersisa + " tahun)", false));
    body.appendChild(meta);

    var modal = bootstrap.Modal.getOrCreateInstance($("#previewModal"));
    modal.show();
  }

  function buildMetaChip(icon, label, value, mono) {
    var chip = el("div", { className: "preview-meta-chip" });
    chip.appendChild(el("p", { className: "preview-meta-chip-label", innerHTML: '<i class="bi ' + icon + '"></i> ' + escapeHtml(label) }));
    chip.appendChild(el("p", { className: "preview-meta-chip-val" + (mono ? " mono" : "") }, value));
    return chip;
  }

  function downloadSurat(s) {
    var content =
      "SURATIN — Sistem Urusan Administrasi Terintegrasi\n" +
      "============================================\n" +
      "Jenis Surat      : " + s.jenis + "\n" +
      "Nomor Surat      : " + s.letterNumber + "\n" +
      "Kode Arsip       : " + s.archiveCode + "\n" +
      "Pemohon          : " + s.pemohon + "\n" +
      "NIK Pemohon      : " + s.nikPemohon + "\n" +
      "Tanggal Terbit   : " + s.tanggalTerbitLabel + "\n" +
      "Retensi Hingga   : " + s.retensiLabel + "\n" +
      "Diverifikasi Oleh : " + s.diverifikasiOleh + "\n" +
      "Disetujui Oleh    : " + s.disetujuiOleh + "\n" +
      "============================================\n" +
      "Dokumen ini dihasilkan oleh SURATIN (Sistem Urusan Administrasi Terintegrasi).\n" +
      "Mode demo — data tersimpan lokal di perangkat Anda.\n";
    var blob = new Blob([content], { type: "text/plain;charset=utf-8" });
    var url = URL.createObjectURL(blob);
    var a = document.createElement("a");
    a.href = url;
    a.download = s.archiveCode + ".txt";
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
    toast("Unduhan dimulai", s.archiveCode + ".txt", "success");
  }

  function openDelete(s) {
    state.pendingDelete = s;
    var body = $("#deleteBody");
    body.innerHTML =
      "<p>Surat <strong>" + escapeHtml(s.jenis) + "</strong> (" + escapeHtml(s.archiveCode) + ") akan dihapus permanen dari arsip.</p>" +
      '<p class="small text-muted d-flex align-items-center gap-1"><i class="bi bi-clock"></i> Retensi seharusnya berlaku hingga ' + escapeHtml(s.retensiLabel) + ".</p>";
    var modal = bootstrap.Modal.getOrCreateInstance($("#deleteModal"));
    modal.show();
  }

  function confirmDelete() {
    var s = state.pendingDelete;
    if (!s) return;
    state.arsip = state.arsip.filter(function (item) { return item.id !== s.id; });
    toast("Surat dihapus", s.archiveCode + " (" + s.jenis + ") telah dihapus dari arsip.", "success");
    bootstrap.Modal.getOrCreateInstance($("#deleteModal")).hide();
    state.pendingDelete = null;
    loadArsip();
  }

  function openDrawer() {
    $("#sidebar").classList.add("show");
    $("#drawerBackdrop").classList.add("show");
  }
  function closeDrawer() {
    $("#sidebar").classList.remove("show");
    $("#drawerBackdrop").classList.remove("show");
  }

  function bindEvents() {
    $all("[data-disabled]").forEach(function (btn) {
      btn.addEventListener("click", function (e) {
        e.preventDefault();
        var label = btn.getAttribute("data-disabled");
        toast("Modul belum tersedia", "\u201c" + label + "\u201d berada di luar cakupan halaman ini (demo).");
        closeDrawer();
      });
    });

    var btnOpen = $("#btnOpenDrawer");
    if (btnOpen) btnOpen.addEventListener("click", openDrawer);
    var backdrop = $("#drawerBackdrop");
    if (backdrop) backdrop.addEventListener("click", closeDrawer);

    var btnConfirm = $("#btnConfirmDelete");
    if (btnConfirm) btnConfirm.addEventListener("click", confirmDelete);

    var btnDl = $("#btnDownloadPreview");
    if (btnDl) btnDl.addEventListener("click", function () {
      if (state.pendingPreview) downloadSurat(state.pendingPreview);
    });

    var searchInput = $("#arsipSearch");
    if (searchInput) {
      var debounce;
      searchInput.addEventListener("input", function () {
        state.query = searchInput.value.trim();
        clearTimeout(debounce);
        debounce = setTimeout(loadArsip, 250);
      });
    }

    var jenisSelect = $("#arsipJenis");
    if (jenisSelect) {
      jenisSelect.addEventListener("change", function () {
        state.jenis = jenisSelect.value;
        loadArsip();
      });
    }

    var btnClear = $("#btnClearExpired");
    if (btnClear) btnClear.addEventListener("click", function () {
      toast("Tidak ada surat kedaluwarsa", "Semua arsip masih dalam masa retensi (10 tahun).");
    });

    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") closeDrawer();
    });
  }

  function init() {
    bindEvents();
    loadArsip();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
