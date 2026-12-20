(function () {
  "use strict";

  var meta = window.SURATIN_LAPORAN_META || {};
  var rawData = Array.isArray(window.SURATIN_LAPORAN_DATA) ? window.SURATIN_LAPORAN_DATA : [];

  var semuaSurat = rawData.map(function (d) {
    return {
      kode: d.kode,
      nama: d.nama,
      nik: d.nik,
      jenis: d.jenis,
      ikon: d.ikon || "bi-file-earmark-text",
      tanggal: new Date(d.tanggal + "T00:00:00"),
      status: d.status,
      nomor: d.nomor || "-"
    };
  });

  var statusInfo = {
    menunggu: { label: "Menunggu Verifikasi", legend: "Menunggu", ikon: "bi-clock", warna: "#c2843a" },
    diteruskan: { label: "Diteruskan ke Kades", legend: "Terverifikasi", ikon: "bi-send", warna: "#4a6fa5" },
    disetujui: { label: "Disetujui Kades", legend: "Disetujui", ikon: "bi-check2", warna: "#0e8d80" },
    selesai: { label: "Surat Selesai", legend: "Surat Selesai", ikon: "bi-check-circle", warna: "#16a34a" },
    ditolak: { label: "Ditolak / Revisi", legend: "Ditolak", ikon: "bi-x-circle", warna: "#c2554a" }
  };

  var urutanStatus = ["selesai", "disetujui", "diteruskan", "menunggu", "ditolak"];
  var namaBulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
  var bulanPendek = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];

  function $(sel) { return document.querySelector(sel); }
  function escapeHtml(s) {
    return String(s == null ? "" : s)
      .replace(/&/g, "&amp;").replace(/</g, "&lt;")
      .replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#39;");
  }
  function getInisial(nama) {
    var kata = String(nama || "").trim().split(/\s+/);
    return ((kata[0] ? kata[0].charAt(0) : "") + (kata[1] ? kata[1].charAt(0) : "")).toUpperCase();
  }
  function formatTglPanjang(tgl) {
    return tgl.getDate() + " " + namaBulan[tgl.getMonth()] + " " + tgl.getFullYear();
  }
  function formatTglPendek(tgl) {
    return String(tgl.getDate()).padStart(2, "0") + "/" + String(tgl.getMonth() + 1).padStart(2, "0") + "/" + tgl.getFullYear();
  }
  function persen(angka, total) {
    return total === 0 ? 0 : Math.round(angka / total * 100);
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

  function getFiltered() {
    var mulaiVal = $("#mulai").value;
    var akhirVal = $("#akhir").value;
    var jenisVal = $("#jenis").value;
    var statusVal = $("#status").value;

    var mulai = mulaiVal ? new Date(mulaiVal + "T00:00:00") : new Date("2000-01-01T00:00:00");
    var akhir = akhirVal ? new Date(akhirVal + "T23:59:59") : new Date("2100-12-31T23:59:59");

    var hasil = semuaSurat.filter(function (s) {
      if (s.tanggal < mulai || s.tanggal > akhir) return false;
      if (jenisVal !== "semua" && s.jenis !== jenisVal) return false;
      if (statusVal !== "semua" && s.status !== statusVal) return false;
      return true;
    });

    hasil.sort(function (a, b) { return b.tanggal - a.tanggal; });

    // Sync backend CSV export URL with active filters
    var csvLink = $("#btnExcel");
    if (csvLink && meta.csvUrl) {
      var params = new URLSearchParams();
      if (mulaiVal) params.set("mulai", mulaiVal);
      if (akhirVal) params.set("akhir", akhirVal);
      if (jenisVal !== "semua") params.set("jenis", jenisVal);
      if (statusVal !== "semua") params.set("status", statusVal);
      csvLink.setAttribute("href", meta.csvUrl + "?" + params.toString());
    }

    return { data: hasil, mulai: mulai, akhir: akhir };
  }

  function hitungStatus(data, status) {
    return data.filter(function (s) { return s.status === status; }).length;
  }

  function tampilLaporan() {
    var result = getFiltered();
    var data = result.data;
    var total = data.length;
    var selesai = hitungStatus(data, "selesai");
    var ditolak = hitungStatus(data, "ditolak");

    $("#infoPeriode").textContent = total + " pengajuan · " + formatTglPanjang(result.mulai) + " — " + formatTglPanjang(result.akhir);
    $("#statTotal").textContent = total;
    $("#statSelesai").textContent = selesai;
    $("#statTolak").textContent = ditolak;
    $("#statProses").textContent = total - selesai - ditolak;
    $("#tagSelesai").textContent = persen(selesai, total) + "% selesai";
    $("#tagTolak").textContent = persen(ditolak, total) + "%";

    tampilGrafikBatang(data, result.mulai, result.akhir);
    tampilDonut(data, total);
    tampilRekap(data);
    tampilRincian(data, total);
  }

  function tampilGrafikBatang(data, mulai, akhir) {
    var bulan = [];
    var tgl = new Date(mulai.getFullYear(), mulai.getMonth(), 1);
    while (tgl <= akhir && bulan.length < 18) {
      bulan.push({ bulan: tgl.getMonth(), tahun: tgl.getFullYear(), jumlah: 0, tolak: 0 });
      tgl.setMonth(tgl.getMonth() + 1);
    }

    data.forEach(function (s) {
      bulan.forEach(function (b) {
        if (s.tanggal.getMonth() === b.bulan && s.tanggal.getFullYear() === b.tahun) {
          b.jumlah++;
          if (s.status === "ditolak") b.tolak++;
        }
      });
    });

    var maks = Math.max(1, Math.max.apply(null, bulan.map(function (b) { return b.jumlah; })));

    var yAxis = $("#lapYAxis");
    yAxis.innerHTML = "";
    for (var s = 4; s >= 0; s--) {
      var y = document.createElement("span");
      y.className = "y-label";
      y.textContent = String(Math.round(maks * s / 4));
      yAxis.appendChild(y);
    }

    var chart = $("#lapBarChart");
    chart.innerHTML = "";
    bulan.forEach(function (b) {
      var diterima = b.jumlah - b.tolak;
      var col = document.createElement("div");
      col.className = "bar-col" + (b.jumlah === maks && b.jumlah > 0 ? " peak" : "");

      var group = document.createElement("div");
      group.className = "bar-group";

      var green = document.createElement("div");
      green.className = "bar-green";
      green.setAttribute("data-tip", "Diterima: " + diterima);
      green.style.height = (diterima / maks * 100) + "%";

      var red = document.createElement("div");
      red.className = "bar-red";
      red.setAttribute("data-tip", "Ditolak: " + b.tolak);
      red.style.height = (b.tolak / maks * 100) + "%";

      group.appendChild(green);
      group.appendChild(red);
      col.appendChild(group);

      var label = document.createElement("span");
      label.className = "bar-x";
      label.textContent = bulanPendek[b.bulan] + " " + String(b.tahun).slice(2);
      col.appendChild(label);
      chart.appendChild(col);
    });

    $("#lapTotalBulan").textContent = String(data.length);
    $("#lapTotalTolak").textContent = String(hitungStatus(data, "ditolak"));
  }

  function tampilDonut(data, total) {
    var wrap = $("#lapDonut");
    var legend = $("#lapDonutLegend");
    var donutSize = 184;
    var centerPt = donutSize / 2;
    var labelRadius = 62;
    var gap = 0.6;
    var cumulative = 0;
    var stops = [];

    urutanStatus.forEach(function (st) {
      var jumlah = hitungStatus(data, st);
      var pct = total === 0 ? 0 : jumlah / total * 100;
      var start = cumulative;
      var segEnd = cumulative + pct - gap;
      if (segEnd < start) segEnd = start;
      stops.push(statusInfo[st].warna + " " + start + "% " + segEnd + "%");
      stops.push("#ffffff " + segEnd + "% " + (cumulative + pct) + "%");
      cumulative += pct;
    });

    var donut = document.createElement("div");
    donut.className = "donut";
    donut.style.background = total === 0 ? "conic-gradient(#e8efec 0% 100%)" : "conic-gradient(" + stops.join(", ") + ")";

    cumulative = 0;
    urutanStatus.forEach(function (st) {
      var jumlah = hitungStatus(data, st);
      var pct = total === 0 ? 0 : jumlah / total * 100;
      var midPct = cumulative + pct / 2;
      var angle = midPct / 100 * 2 * Math.PI;
      var hoverZone = document.createElement("div");
      hoverZone.className = "donut-segment-hover";
      hoverZone.setAttribute("data-tip", statusInfo[st].legend + ": " + jumlah + " (" + Math.round(pct) + "%)");
      hoverZone.style.left = (centerPt + labelRadius * Math.sin(angle)) + "px";
      hoverZone.style.top = (centerPt - labelRadius * Math.cos(angle)) + "px";
      donut.appendChild(hoverZone);
      cumulative += pct;
    });

    var center = document.createElement("div");
    center.className = "donut-center";
    center.innerHTML = '<div class="donut-center-num">' + total + '</div><div class="donut-center-label">Pengajuan</div>';
    wrap.innerHTML = "";
    wrap.appendChild(donut);
    wrap.appendChild(center);

    legend.innerHTML = "";
    urutanStatus.forEach(function (st) {
      var jumlah = hitungStatus(data, st);
      var pct = total === 0 ? 0 : Math.round(jumlah / total * 100);
      var item = document.createElement("div");
      item.className = "donut-legend-item";
      item.innerHTML =
        '<div class="donut-legend-row">' +
          '<span class="donut-legend-label"><span class="donut-legend-dot" style="background:' + statusInfo[st].warna + '"></span> ' + statusInfo[st].legend + '</span>' +
          '<span class="donut-legend-val">' + jumlah + '  ·  ' + pct + '%</span>' +
        '</div>' +
        '<div class="donut-legend-bar"><div class="donut-legend-bar-fill" style="width:' + pct + '%; background:' + statusInfo[st].warna + '"></div></div>';
      legend.appendChild(item);
    });
  }

  function tampilRekap(data) {
    var kelompok = {};
    var ikonMap = {};
    data.forEach(function (s) {
      if (!kelompok[s.jenis]) kelompok[s.jenis] = [];
      kelompok[s.jenis].push(s);
      ikonMap[s.jenis] = s.ikon;
    });

    var keys = Object.keys(kelompok).sort();
    var isi = "";
    keys.forEach(function (jenis) {
      var list = kelompok[jenis];
      var terbit = list.filter(function (x) { return x.status === "selesai"; }).length;
      var tolak = list.filter(function (x) { return x.status === "ditolak"; }).length;
      var p = persen(terbit, list.length);

      isi += "<tr>";
      isi += '<td><div class="jenis-cell"><span class="jenis-icon"><i class="bi ' + escapeHtml(ikonMap[jenis]) + '"></i></span>' + escapeHtml(jenis) + "</div></td>";
      isi += '<td class="cell-strong">' + list.length + "</td>";
      isi += '<td class="text-emerald">' + terbit + "</td>";
      isi += '<td class="text-rose">' + tolak + "</td>";
      isi += '<td><div class="rekap-progress"><div class="track"><span class="bar-fill" style="width:' + p + '%"></span></div><span class="pct">' + p + "%</span></div></td>";
      isi += "</tr>";
    });

    if (isi === "") {
      isi = '<tr><td colspan="5" class="table-empty">Tidak ada data pada periode ini</td></tr>';
    }
    $("#tabelRekap").innerHTML = isi;
  }

  function tampilRincian(data, total) {
    var tampil = data.slice(0, 20);
    var isi = "";
    tampil.forEach(function (s) {
      var st = statusInfo[s.status] || statusInfo.menunggu;
      isi += "<tr>";
      isi += '<td><span class="code-chip">' + escapeHtml(s.kode) + "</span></td>";
      isi += '<td><div class="person-cell"><span class="person-avatar">' + escapeHtml(getInisial(s.nama)) + '</span><div><span class="person-name">' + escapeHtml(s.nama) + '</span><span class="person-sub">' + escapeHtml(s.nik) + "</span></div></div></td>";
      isi += "<td>" + escapeHtml(s.jenis) + "</td>";
      isi += "<td>" + formatTglPendek(s.tanggal) + "</td>";
      isi += '<td><span class="status-pill ' + escapeHtml(s.status) + '"><i class="bi ' + st.ikon + '"></i>' + st.label + "</span></td>";
      isi += '<td class="nomor-cell">' + (s.nomor === "-" ? "—" : escapeHtml(s.nomor)) + "</td>";
      isi += "</tr>";
    });

    if (isi === "") {
      isi = '<tr><td colspan="6" class="table-empty">Tidak ada pengajuan yang cocok</td></tr>';
    }
    $("#tabelRincian").innerHTML = isi;
    $("#infoRincian").textContent = "Menampilkan " + tampil.length + " dari " + total + " pengajuan terbaru.";
  }

  function openDrawer() {
    $("#sidebar")?.classList.add("show");
    $("#drawerBackdrop")?.classList.add("show");
  }
  function closeDrawer() {
    $("#sidebar")?.classList.remove("show");
    $("#drawerBackdrop")?.classList.remove("show");
  }

  function init() {
    $("#filterForm")?.addEventListener("submit", function (e) {
      e.preventDefault();
      tampilLaporan();
      toast("Filter diterapkan", "Laporan diperbarui sesuai periode terpilih.", "success");
    });

    $("#btnReset")?.addEventListener("click", function () {
      $("#mulai").value = meta.defaultStart || "2026-05-01";
      $("#akhir").value = meta.defaultEnd || "2026-11-30";
      $("#jenis").value = "semua";
      $("#status").value = "semua";
      tampilLaporan();
      toast("Filter direset", "Menampilkan seluruh data laporan.");
    });

    $("#btnPdf")?.addEventListener("click", function (e) {
      e.preventDefault();
      window.print();
    });

    $("#btnOpenDrawer")?.addEventListener("click", openDrawer);
    $("#drawerBackdrop")?.addEventListener("click", closeDrawer);
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") closeDrawer();
    });

    tampilLaporan();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
