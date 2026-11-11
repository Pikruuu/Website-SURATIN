(function () {
  "use strict";

  var ARSIP_COUNT = 8;

  var DATA = {
    stats: [
      { label: "Total Pengguna", value: 8, badge: "4 peran", badgeTone: "green", iconKey: "users" },
      { label: "Total Pengajuan", value: 20, badge: "3 bulan ini", badgeTone: "green", iconKey: "document" },
      { label: "Antrean Verifikasi", value: 4, badge: "Perlu aksi", badgeTone: "orange", iconKey: "clock" },
      { label: "Surat Terbit", value: ARSIP_COUNT, badge: ARSIP_COUNT + " arsip", badgeTone: "green", iconKey: "archive" }
    ],
    monthlyChart: [
      { bulan: "Jun", total: 1, ditolak: 0 },
      { bulan: "Jul", total: 2, ditolak: 0 },
      { bulan: "Agu", total: 2, ditolak: 0 },
      { bulan: "Sep", total: 3, ditolak: 1 },
      { bulan: "Okt", total: 8, ditolak: 2 },
      { bulan: "Nov", total: 3, ditolak: 0 }
    ],
    total6Bulan: 19,
    statusDistribution: [
      { status: "selesai", label: "Surat Selesai", jumlah: 8, tone: "green" },
      { status: "disetujui", label: "Disetujui", jumlah: 2, tone: "teal" },
      { status: "terverifikasi", label: "Terverifikasi", jumlah: 3, tone: "blue" },
      { status: "menunggu", label: "Menunggu", jumlah: 4, tone: "orange" },
      { status: "ditolak", label: "Ditolak", jumlah: 3, tone: "red" }
    ],
    totalPengajuan: 20,
    activities: [
      { id: "a1", aktor: "Nur Halimah", peranAktor: "Warga", aksi: "Mengajukan Pengajuan Akta Kelahiran", suratTerkait: "SRT-2026-0020", waktuLabel: "3 jam lalu", isApproval: false },
      { id: "a2", aktor: "Dewi Lestari", peranAktor: "Warga", aksi: "Pengajuan Kartu Keluarga telah terbit", suratTerkait: "SRT-2026-0004", waktuLabel: "1 hari lalu", isApproval: false },
      { id: "a3", aktor: "Budi Santoso", peranAktor: "Warga", aksi: "Pembaruan Kartu Keluarga telah terbit", suratTerkait: "SRT-2026-0003", waktuLabel: "2 hari lalu", isApproval: false },
      { id: "a4", aktor: "Agus Pratama", peranAktor: "Warga", aksi: "Mengajukan Pengajuan Kartu Tanda Penduduk", suratTerkait: "SRT-2026-0005", waktuLabel: "3 hari lalu", isApproval: false },
      { id: "a5", aktor: "Siti Aminah", peranAktor: "Petugas Kelurahan", aksi: "Memverifikasi berkas SRT-2026-0006 milik Nur Halimah", suratTerkait: "SRT-2026-0006", waktuLabel: "3 hari lalu", isApproval: false },
      { id: "a6", aktor: "Nur Halimah", peranAktor: "Warga", aksi: "Pembaruan Kartu Tanda Penduduk telah terbit", suratTerkait: "SRT-2026-0006", waktuLabel: "4 hari lalu", isApproval: false },
      { id: "a7", aktor: "H. Ahmad Wijaya", peranAktor: "Kepala Desa", aksi: "Menyetujui SRT-2026-0009 milik Nur Halimah", suratTerkait: "SRT-2026-0009", waktuLabel: "5 hari lalu", isApproval: true }
    ],
    systemHealth: {
      database: "Terhubung",
      totalArsip: ARSIP_COUNT,
      penyimpanan: "25 KB",
      retensiTahun: 10
    }
  };

  var STATUS_COLORS = {
    green: "#16a34a",
    teal: "#0e8d80",
    blue: "#4a6fa5",
    orange: "#c2843a",
    red: "#c2554a"
  };
  var STAT_ICONS = {
    users: "bi-people",
    document: "bi-file-earmark-text",
    clock: "bi-clock",
    archive: "bi-archive",
    warning: "bi-exclamation-triangle"
  };
  var STAT_TILES = {
    green: "bg-green-tile",
    blue: "bg-blue-tile",
    orange: "bg-orange-tile",
    teal: "bg-teal-tile"
  };
  var STAT_BADGES = {
    green: "bg-green-badge",
    blue: "bg-blue-badge",
    orange: "bg-orange-badge",
    teal: "bg-teal-badge"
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

  function renderStats(stats) {
    var container = $("#dashStats");
    container.innerHTML = "";
    stats.forEach(function (s) {
      var col = el("div", { className: "col-12 col-sm-6 col-xl-3" });
      var card = el("div", { className: "stat-card" + (s.badgeTone === "orange" ? " stat-card-orange" : "") });
      card.appendChild(el("p", { className: "stat-value" }, String(s.value)));
      card.appendChild(el("p", { className: "stat-label" }, s.label));
      card.appendChild(el("p", { className: "stat-caption" }, s.badge));
      col.appendChild(card);
      container.appendChild(col);
    });
  }

  function renderBarChart(monthly, total6) {
    var container = $("#barChart");
    if (!container) return;
    var max = Math.max.apply(null, monthly.map(function (m) { return m.total; }));
    container.innerHTML = "";

    var yAxis = $("#barYAxis");
    if (yAxis) {
      yAxis.innerHTML = "";
      var steps = 4;
      for (var i = steps; i >= 0; i--) {
        yAxis.appendChild(el("span", { className: "y-label" }, String(Math.round(max * i / steps))));
      }
    }

    monthly.forEach(function (m) {
      var diterima = m.total - m.ditolak;
      var isPeak = m.total === max;
      var col = el("div", { className: "bar-col" + (isPeak ? " peak" : "") });
      var group = el("div", { className: "bar-group" });
      var green = el("div", { className: "bar-green", "data-tip": "Diterima: " + diterima });
      green.style.height = (diterima / max * 100) + "%";
      var red = el("div", { className: "bar-red", "data-tip": "Ditolak: " + m.ditolak });
      red.style.height = (m.ditolak / max * 100) + "%";
      group.appendChild(green);
      group.appendChild(red);
      col.appendChild(group);
      col.appendChild(el("span", { className: "bar-x" }, m.bulan));
      container.appendChild(col);
    });

    var totalEl = $("#total6Bulan");
    if (totalEl) totalEl.textContent = String(total6);
    var ditolakEl = $("#totalDitolak");
    if (ditolakEl) {
      var totalDitolak = monthly.reduce(function (s, m) { return s + m.ditolak; }, 0);
      ditolakEl.textContent = String(totalDitolak);
    }
  }

  function renderDonut(distribution, total) {
    var wrap = $("#donutChart");
    if (!wrap) return;
    var donutSize = 184;
    var centerPt = donutSize / 2;
    var labelRadius = 62;

    var gap = 0.6;
    var cumulative = 0;
    var stops = [];
    distribution.forEach(function (d) {
      var pct = (d.jumlah / total) * 100;
      var start = cumulative;
      var segEnd = cumulative + pct - gap;
      if (segEnd < start) segEnd = start;
      stops.push(STATUS_COLORS[d.tone] + " " + start + "% " + segEnd + "%");
      stops.push("var(--mcp-card) " + segEnd + "% " + (cumulative + pct) + "%");
      cumulative += pct;
    });

    var donut = el("div", { className: "donut" });
    donut.style.background = "conic-gradient(" + stops.join(", ") + ")";

    cumulative = 0;
    distribution.forEach(function (d) {
      var pct = (d.jumlah / total) * 100;
      var midPct = cumulative + pct / 2;
      var angle = midPct / 100 * 2 * Math.PI;
      var x = centerPt + labelRadius * Math.sin(angle);
      var y = centerPt - labelRadius * Math.cos(angle);
      var hoverZone = el("div", { className: "donut-segment-hover", "data-tip": d.label + ": " + d.jumlah + " (" + Math.round(pct) + "%)" });
      hoverZone.style.left = x + "px";
      hoverZone.style.top = y + "px";
      donut.appendChild(hoverZone);
      cumulative += pct;
    });

    var center = el("div", { className: "donut-center" });
    center.appendChild(el("div", { className: "donut-center-num" }, String(total)));
    center.appendChild(el("div", { className: "donut-center-label" }, "Pengajuan"));
    wrap.innerHTML = "";
    wrap.appendChild(donut);
    wrap.appendChild(center);

    var legend = $("#donutLegend");
    legend.innerHTML = "";
    distribution.forEach(function (d) {
      var pct = Math.round(d.jumlah / total * 100);
      var item = el("div", { className: "donut-legend-item" });
      var row = el("div", { className: "donut-legend-row" });
      var label = el("span", { className: "donut-legend-label" });
      var dot = el("span", { className: "donut-legend-dot" });
      dot.style.background = STATUS_COLORS[d.tone];
      label.appendChild(dot);
      label.appendChild(document.createTextNode(" " + d.label));
      row.appendChild(label);
      row.appendChild(el("span", { className: "donut-legend-val" }, d.jumlah + "  ·  " + pct + "%"));
      item.appendChild(row);
      var bar = el("div", { className: "donut-legend-bar" });
      var fill = el("div", { className: "donut-legend-bar-fill" });
      fill.style.width = pct + "%";
      fill.style.background = STATUS_COLORS[d.tone];
      bar.appendChild(fill);
      item.appendChild(bar);
      legend.appendChild(item);
    });

    var selesai = distribution.find(function (d) { return d.status === "selesai"; });
    var ditolak = distribution.find(function (d) { return d.status === "ditolak"; });
    if (selesai && ditolak) {
      var selesaiPct = Math.round(selesai.jumlah / total * 100);
      var ditolakPct = Math.round(ditolak.jumlah / total * 100);
      var insight = el("div", { className: "donut-insight" });
      insight.innerHTML = '<i class="bi bi-graph-up"></i> Tingkat penyelesaian <strong>' + selesaiPct + '%</strong> · Penolakan <strong>' + ditolakPct + '%</strong>';
      legend.appendChild(insight);
    }
  }

  function renderActivity(activities) {
    var container = $("#activityLog");
    if (!container) return;
    container.innerHTML = "";
    activities.forEach(function (a) {
      var item = el("div", { className: "activity-item" });
      var content = el("div", { className: "activity-content" });
      var head = el("div", { className: "d-flex justify-content-between align-items-baseline gap-2" });
      head.appendChild(el("span", { className: "activity-actor" }, a.aktor));
      head.appendChild(el("span", { className: "activity-time" }, a.waktuLabel));
      content.appendChild(head);
      var desc = '<span>' + escapeHtml(a.aksi) + "</span>";
      if (a.suratTerkait) {
        desc += ' <span class="activity-code">' + escapeHtml(a.suratTerkait) + "</span>";
      }
      content.appendChild(el("p", { className: "activity-desc", innerHTML: desc }));
      item.appendChild(content);
      container.appendChild(item);
    });
  }

  function renderHealth(h) {
    var arsip = $("#healthArsip");
    var storage = $("#healthStorage");
    var retensi = $("#healthRetensi");
    if (arsip) arsip.textContent = h.totalArsip + " dokumen";
    if (storage) storage.textContent = h.penyimpanan;
    if (retensi) retensi.textContent = h.retensiTahun + " tahun";
  }

  function renderAll() {
    renderStats(DATA.stats);
    renderBarChart(DATA.monthlyChart, DATA.total6Bulan);
    renderDonut(DATA.statusDistribution, DATA.totalPengajuan);
    renderActivity(DATA.activities);
    renderHealth(DATA.systemHealth);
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

    var btnReset = $("#btnReset");
    if (btnReset) btnReset.addEventListener("click", function () {
      toast("Reset data demo", "Data demo dipulihkan ke kondisi awal.", "success");
      renderAll();
    });

    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") closeDrawer();
    });
  }

  function init() {
    bindEvents();
    renderAll();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
