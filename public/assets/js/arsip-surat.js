(function () {
  "use strict";

  var meta = window.SURATIN_ARSIP_META || {};
  var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

  var state = {
    arsip: Array.isArray(window.SURATIN_ARSIP) ? window.SURATIN_ARSIP : [],
    query: "",
    jenis: "semua",
    pendingDelete: null,
    pendingPreview: null
  };

  function $(sel, root) { return (root || document).querySelector(sel); }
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

  async function loadArsip() {
    var params = new URLSearchParams();
    if (state.query) params.set("q", state.query);
    if (state.jenis && state.jenis !== "semua") params.set("jenis", state.jenis);

    try {
      var res = await fetch(meta.dataUrl + "?" + params.toString(), {
        headers: { Accept: "application/json" }
      });
      if (!res.ok) throw new Error("Gagal memuat data arsip.");
      var json = await res.json();
      state.arsip = json.data || [];
      renderArsip(state.arsip, json.total_all);
      var expEl = $("#arsipExpired");
      if (expEl && typeof json.expired_count === "number") {
        expEl.textContent = String(json.expired_count);
        var btnClear = $("#btnClearExpired");
        if (btnClear) {
          btnClear.hidden = json.expired_count === 0;
          btnClear.innerHTML = '<i class="bi bi-trash3"></i> Bersihkan ' + json.expired_count + ' Arsip Kedaluwarsa';
        }
      }
    } catch (err) {
      toast("Gagal memuat", err.message, "destructive");
    }
  }

  function renderArsip(surat, totalAll) {
    var grid = $("#arsipGrid");
    var totalEl = $("#arsipTotal");
    if (totalEl && totalAll != null) totalEl.textContent = String(totalAll);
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
    var card = el("div", { className: "letter-card" });

    var headText = el("div", {});
    headText.appendChild(el("h3", { className: "letter-title" }, s.jenis));
    headText.appendChild(el("p", { className: "letter-number" }, s.letterNumber));
    card.appendChild(headText);

    var metaWrap = el("div", { className: "letter-meta" });
    metaWrap.appendChild(buildMetaRow("bi-person", s.pemohon));
    metaWrap.appendChild(buildMetaRow("bi-calendar3", s.tanggalTerbitLabel));
    var codeRow = el("div", { className: "letter-meta-row" });
    codeRow.innerHTML = '<i class="bi bi-file-earmark-text"></i><span class="letter-code-chip">' + escapeHtml(s.archiveCode) + "</span>";
    metaWrap.appendChild(codeRow);
    card.appendChild(metaWrap);

    var ret = el("div", { className: "letter-retention" });
    if (s.isExpired) {
      ret.innerHTML = '<i class="bi bi-exclamation-triangle text-danger"></i><span class="text-danger">Masa retensi berakhir <strong>' + escapeHtml(s.retensiLabel) + "</strong> (siap dihapus)</span>";
    } else {
      ret.innerHTML = '<i class="bi bi-archive"></i><span>Retensi berlaku hingga <strong>' + escapeHtml(s.retensiLabel) + "</strong> (" + s.tahunTersisa + " tahun lagi)</span>";
    }
    card.appendChild(ret);

    var actions = el("div", { className: "letter-actions" });
    var btnPreview = el("button", { type: "button", className: "btn-pratinjau" });
    btnPreview.innerHTML = '<i class="bi bi-eye"></i> Pratinjau';
    btnPreview.addEventListener("click", function () { openPreview(s); });
    actions.appendChild(btnPreview);

    var btnDownload = el("a", { href: s.downloadUrl, className: "btn-unduh text-decoration-none d-inline-flex align-items-center justify-content-center gap-1" });
    btnDownload.innerHTML = '<i class="bi bi-download"></i> Unduh';
    actions.appendChild(btnDownload);

    if (s.isExpired || meta.isAdmin) {
      var btnDelete = el("button", { type: "button", className: "btn btn-sm btn-outline-danger rounded-3", title: s.isExpired ? "Hapus arsip kedaluwarsa" : "Hapus arsip" });
      btnDelete.innerHTML = '<i class="bi bi-trash3"></i>';
      btnDelete.addEventListener("click", function () { openDelete(s); });
      actions.appendChild(btnDelete);
    }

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
    kopBrand.appendChild(el("div", { className: "surat-kop-badge", innerHTML: '<i class="bi bi-shield-check"></i>' }));
    kopBrand.appendChild(el("div", null, [
      el("p", { className: "surat-kop-title" }, "Pemerintah " + (meta.kelurahan || "Kelurahan Sukamaju")),
      el("p", { className: "surat-kop-sub" }, (meta.kecamatan || "Kecamatan Cimahi Selatan") + " · " + (meta.kota || "Kota Cimahi"))
    ]));
    kop.appendChild(kopBrand);
    kop.appendChild(el("div", { className: "small", innerHTML: '<span class="letter-code-chip">' + escapeHtml(s.archiveCode) + "</span>" }));
    wrap.appendChild(kop);

    var bodyDiv = el("div", { className: "surat-body" });
    bodyDiv.appendChild(el("p", { className: "surat-type-label" }, "Surat"));
    bodyDiv.appendChild(el("p", { className: "surat-type" }, s.jenis));
    bodyDiv.appendChild(el("p", { className: "surat-nomor" }, "Nomor: " + s.letterNumber));
    var text = el("div", { className: "surat-text" });
    text.appendChild(el("p", null, "Yang bertanda tangan di bawah ini, Kepala " + (meta.kelurahan || "Kelurahan Sukamaju") + ", menerangkan bahwa:"));
    var data = el("div", { className: "surat-data" });
    data.appendChild(el("span", { className: "surat-data-label" }, "Nama"));
    data.appendChild(el("span", { className: "surat-data-val" }, s.pemohon));
    data.appendChild(el("span", { className: "surat-data-label" }, "NIK"));
    data.appendChild(el("span", { className: "surat-data-val" }, s.nikPemohon));
    data.appendChild(el("span", { className: "surat-data-label" }, "Tanggal Terbit"));
    data.appendChild(el("span", { className: "surat-data-val" }, s.tanggalTerbitLabel));
    text.appendChild(data);
    if (s.ringkasan) {
      text.appendChild(el("p", { className: "text-muted fst-italic mt-2 small" }, s.ringkasan));
    }
    bodyDiv.appendChild(text);

    var sig = el("div", { className: "surat-sig" });
    sig.appendChild(el("div", { className: "surat-sig-box", innerHTML: "<p class='text-muted'>Diverifikasi:</p><p class='fw-semibold'>" + escapeHtml(s.diverifikasiOleh) + "</p>" }));
    var rightSig = el("div", { className: "surat-sig-box", innerHTML: "<p class='text-muted'>Menyetujui,</p>" });
    if (s.hasSignature) {
      var sigImg = el("img", { src: s.signatureUrl, alt: "Tanda tangan Kepala Desa", style: "max-height:48px; margin:4px auto; display:block;" });
      rightSig.appendChild(sigImg);
    } else {
      rightSig.appendChild(el("div", { className: "surat-sig-seal", innerHTML: '<i class="bi bi-shield-check"></i>' }));
    }
    rightSig.appendChild(el("p", { className: "fw-semibold" }, s.disetujuiOleh));
    rightSig.appendChild(el("p", { className: "text-muted" }, "Kepala Desa"));
    sig.appendChild(rightSig);
    bodyDiv.appendChild(sig);
    wrap.appendChild(bodyDiv);
    body.appendChild(wrap);

    var metaChips = el("div", { className: "preview-meta" });
    metaChips.appendChild(buildMetaChip("bi-hash", "Kode Arsip", s.archiveCode, true));
    metaChips.appendChild(buildMetaChip("bi-calendar3", "Tanggal Terbit", s.tanggalTerbitLabel, false));
    metaChips.appendChild(buildMetaChip("bi-person", "Pemohon", s.pemohon, false));
    metaChips.appendChild(buildMetaChip("bi-file-earmark-check", "Retensi Hingga", s.retensiLabel + (s.isExpired ? " (Kedaluwarsa)" : " (" + s.tahunTersisa + " tahun)"), false));
    body.appendChild(metaChips);

    var btnDl = $("#btnDownloadPreview");
    if (btnDl) btnDl.setAttribute("href", s.downloadUrl);

    var btnPrint = $("#btnPrintPreview");
    if (btnPrint) {
      if (s.cetakUrl) {
        btnPrint.hidden = false;
        btnPrint.setAttribute("href", s.cetakUrl);
      } else {
        btnPrint.hidden = true;
      }
    }

    bootstrap.Modal.getOrCreateInstance($("#previewModal")).show();
  }

  function buildMetaChip(icon, label, value, mono) {
    var chip = el("div", { className: "preview-meta-chip" });
    chip.appendChild(el("p", { className: "preview-meta-chip-label", innerHTML: '<i class="bi ' + icon + '"></i> ' + escapeHtml(label) }));
    chip.appendChild(el("p", { className: "preview-meta-chip-val" + (mono ? " mono" : "") }, value));
    return chip;
  }

  function openDelete(s) {
    state.pendingDelete = s;
    var body = $("#deleteBody");
    body.innerHTML =
      "<p>Surat <strong>" + escapeHtml(s.jenis) + "</strong> (" + escapeHtml(s.archiveCode) + ") akan dihapus permanen dari arsip.</p>" +
      '<p class="small text-muted d-flex align-items-center gap-1"><i class="bi bi-clock"></i> Retensi: ' + escapeHtml(s.retensiLabel) + (s.isExpired ? " (sudah kedaluwarsa)" : "") + ".</p>";
    bootstrap.Modal.getOrCreateInstance($("#deleteModal")).show();
  }

  async function confirmDelete() {
    var s = state.pendingDelete;
    if (!s) return;
    try {
      var res = await fetch(s.deleteUrl, {
        method: "DELETE",
        headers: {
          "X-CSRF-TOKEN": csrf,
          Accept: "application/json"
        }
      });
      var json = await res.json();
      if (!res.ok) throw new Error(json.message || "Gagal menghapus arsip.");
      toast("Surat dihapus", json.message, "success");
      bootstrap.Modal.getOrCreateInstance($("#deleteModal")).hide();
      state.pendingDelete = null;
      loadArsip();
    } catch (err) {
      toast("Gagal menghapus", err.message, "destructive");
    }
  }

  async function clearExpired() {
    if (!confirm("Hapus seluruh arsip surat yang telah melewati masa retensi 10 tahun?")) return;
    try {
      var res = await fetch(meta.clearExpiredUrl, {
        method: "DELETE",
        headers: {
          "X-CSRF-TOKEN": csrf,
          Accept: "application/json"
        }
      });
      var json = await res.json();
      if (!res.ok) throw new Error(json.message || "Gagal membersihkan arsip.");
      toast("Berhasil", json.message, "success");
      loadArsip();
    } catch (err) {
      toast("Gagal", err.message, "destructive");
    }
  }

  function openDrawer() {
    $("#sidebar")?.classList.add("show");
    $("#drawerBackdrop")?.classList.add("show");
  }
  function closeDrawer() {
    $("#sidebar")?.classList.remove("show");
    $("#drawerBackdrop")?.classList.remove("show");
  }

  function bindEvents() {
    $("#btnOpenDrawer")?.addEventListener("click", openDrawer);
    $("#drawerBackdrop")?.addEventListener("click", closeDrawer);
    $("#btnConfirmDelete")?.addEventListener("click", confirmDelete);
    $("#btnClearExpired")?.addEventListener("click", clearExpired);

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

    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") closeDrawer();
    });
  }

  function init() {
    bindEvents();
    renderArsip(state.arsip, state.arsip.length);
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
