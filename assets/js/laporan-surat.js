(function () {
  "use strict";

  class Surat {
    #kode;
    #nama;
    #nik;
    #jenis;
    #tanggal;
    #status;
    #nomor;

    constructor(kode, nama, nik, jenis, tanggal, status, nomor) {
      this.#kode = kode;
      this.#nama = nama;
      this.#nik = nik;
      this.#jenis = jenis;
      this.#tanggal = tanggal;
      this.#status = status;
      this.#nomor = nomor || "-";
    }

    getKode() { return this.#kode; }
    getNama() { return this.#nama; }
    getNik() { return this.#nik; }
    getJenis() { return this.#jenis; }
    getTanggal() { return this.#tanggal; }
    getStatus() { return this.#status; }
    getNomor() { return this.#nomor; }

    getInisial() {
      var kata = this.#nama.split(" ");
      var inisial = kata[0] ? kata[0].charAt(0) : "";
      if (kata.length > 1) inisial += kata[1].charAt(0);
      return inisial.toUpperCase();
    }
  }

  var Exportable = ["exportExcel", "exportPDF"];

  class Laporan {
    #daftarSurat;

    constructor(daftarSurat) {
      if (this.constructor === Laporan) {
        throw new Error("class Laporan tidak bisa dibuat langsung");
      }
      for (var i = 0; i < Exportable.length; i++) {
        if (typeof this[Exportable[i]] !== "function") {
          throw new Error("method " + Exportable[i] + " belum dibuat");
        }
      }
      this.#daftarSurat = daftarSurat;
    }

    getSemuaSurat() { return this.#daftarSurat; }

    generate() { return []; }

    hitungTotal() { return this.generate().length; }

    hitungStatus(status) {
      var data = this.generate();
      var jumlah = 0;
      for (var i = 0; i < data.length; i++) {
        if (data[i].getStatus() === status) jumlah++;
      }
      return jumlah;
    }

    kelompokPerJenis() {
      var data = this.generate();
      var hasil = {};
      for (var i = 0; i < data.length; i++) {
        var jenis = data[i].getJenis();
        if (hasil[jenis] == null) hasil[jenis] = [];
        hasil[jenis].push(data[i]);
      }
      return hasil;
    }
  }

  class LaporanSurat extends Laporan {
    #tglMulai;
    #tglAkhir;
    #jenis;
    #status;

    constructor(daftarSurat, tglMulai, tglAkhir, jenis, status) {
      super(daftarSurat);
      this.#tglMulai = tglMulai;
      this.#tglAkhir = tglAkhir;
      this.#jenis = jenis;
      this.#status = status;
    }

    getTglMulai() { return this.#tglMulai; }
    getTglAkhir() { return this.#tglAkhir; }

    generate() {
      var semua = this.getSemuaSurat();
      var hasil = [];

      for (var i = 0; i < semua.length; i++) {
        var s = semua[i];
        if (s.getTanggal() < this.#tglMulai || s.getTanggal() > this.#tglAkhir) continue;
        if (this.#jenis !== "semua" && s.getJenis() !== this.#jenis) continue;
        if (this.#status !== "semua" && s.getStatus() !== this.#status) continue;
        hasil.push(s);
      }

      hasil.sort(function (a, b) { return b.getTanggal() - a.getTanggal(); });
      return hasil;
    }

    exportExcel() {
      var data = this.generate();
      var isi = "Kode;Pemohon;NIK;Jenis Surat;Tanggal;Status;Nomor Surat\n";
      for (var i = 0; i < data.length; i++) {
        var s = data[i];
        isi += s.getKode() + ";" + s.getNama() + ";'" + s.getNik() + ";" + s.getJenis() + ";" +
          formatTglPendek(s.getTanggal()) + ";" + statusInfo[s.getStatus()].label + ";" + s.getNomor() + "\n";
      }
      var file = new Blob(["\uFEFF" + isi], { type: "text/csv;charset=utf-8" });
      var link = document.createElement("a");
      link.href = URL.createObjectURL(file);
      link.download = "laporan-surat.csv";
      link.click();
      URL.revokeObjectURL(link.href);
    }

    exportPDF() {
      window.print();
    }
  }

  var dataSurat = [
    ["SRT-2026-0020", "Nur Halimah", "3201010101010007", "Surat Keterangan Tidak Mampu", "2026-11-03", "menunggu"],
    ["SRT-2026-0004", "Dewi Lestari", "3201010101010005", "Surat Keterangan Domisili", "2026-11-02", "menunggu"],
    ["SRT-2026-0003", "Budi Santoso", "3201010101010001", "Surat Keterangan Pindah", "2026-11-01", "menunggu"],
    ["SRT-2026-0005", "Agus Pratama", "3201010101010006", "Surat Keterangan Tidak Mampu", "2026-10-31", "menunggu"],
    ["SRT-2026-0006", "Nur Halimah", "3201010101010007", "Surat Pengantar KTP", "2026-10-29", "diteruskan"],
    ["SRT-2026-0007", "Dewi Lestari", "3201010101010005", "Surat Keterangan Usaha", "2026-10-27", "diteruskan"],
    ["SRT-2026-0009", "Nur Halimah", "3201010101010007", "Surat Keterangan Pindah", "2026-10-25", "disetujui"],
    ["SRT-2026-0008", "Agus Pratama", "3201010101010006", "Surat Keterangan Domisili", "2026-10-22", "diteruskan"],
    ["SRT-2026-0010", "Budi Santoso", "3201010101010001", "Surat Pengantar KTP", "2026-10-19", "disetujui"],
    ["SRT-2026-0011", "Dewi Lestari", "3201010101010005", "Surat Keterangan Tidak Mampu", "2026-10-09", "ditolak"],
    ["SRT-2026-0018", "Dewi Lestari", "3201010101010005", "Surat Keterangan Domisili", "2026-10-04", "selesai", "470/007/KEL-SKM/X/2026"],
    ["SRT-2026-0012", "Agus Pratama", "3201010101010006", "Surat Keterangan Usaha", "2026-09-24", "ditolak"],
    ["SRT-2026-0013", "Budi Santoso", "3201010101010001", "Surat Keterangan Domisili", "2026-09-18", "selesai", "470/006/KEL-SKM/IX/2026"],
    ["SRT-2026-0014", "Nur Halimah", "3201010101010007", "Surat Keterangan Usaha", "2026-09-05", "selesai", "470/005/KEL-SKM/IX/2026"],
    ["SRT-2026-0015", "Agus Pratama", "3201010101010006", "Surat Pengantar KTP", "2026-08-21", "selesai", "470/004/KEL-SKM/VIII/2026"],
    ["SRT-2026-0016", "Dewi Lestari", "3201010101010005", "Surat Keterangan Pindah", "2026-08-07", "selesai", "470/003/KEL-SKM/VIII/2026"],
    ["SRT-2026-0017", "Budi Santoso", "3201010101010001", "Surat Keterangan Usaha", "2026-07-23", "selesai", "470/002/KEL-SKM/VII/2026"],
    ["SRT-2026-0001", "Nur Halimah", "3201010101010007", "Surat Pengantar KTP", "2026-07-10", "selesai", "470/001/KEL-SKM/VII/2026"],
    ["SRT-2026-0002", "Agus Pratama", "3201010101010006", "Surat Keterangan Domisili", "2026-06-12", "selesai", "470/000/KEL-SKM/VI/2026"]
  ];

  var semuaSurat = dataSurat.map(function (d) {
    return new Surat(d[0], d[1], d[2], d[3], new Date(d[4]), d[5], d[6]);
  });

  var statusInfo = {
    menunggu: { label: "Menunggu Verifikasi", legend: "Menunggu", ikon: "bi-clock", warna: "#c2843a" },
    diteruskan: { label: "Diteruskan ke Kades", legend: "Terverifikasi", ikon: "bi-send", warna: "#4a6fa5" },
    disetujui: { label: "Disetujui Kades", legend: "Disetujui", ikon: "bi-check2", warna: "#0e8d80" },
    selesai: { label: "Surat Selesai", legend: "Surat Selesai", ikon: "bi-check-circle", warna: "#16a34a" },
    ditolak: { label: "Ditolak / Revisi", legend: "Ditolak", ikon: "bi-x-circle", warna: "#c2554a" }
  };

  var urutanStatus = ["selesai", "disetujui", "diteruskan", "menunggu", "ditolak"];

  var ikonJenis = {
    "Surat Keterangan Domisili": "bi-house",
    "Surat Keterangan Usaha": "bi-briefcase",
    "Surat Keterangan Pindah": "bi-geo-alt",
    "Surat Keterangan Tidak Mampu": "bi-heart",
    "Surat Pengantar KTP": "bi-person-vcard"
  };

  var namaBulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
  var bulanPendek = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];

  function $(sel) { return document.querySelector(sel); }

  function formatTglPanjang(tgl) {
    return tgl.getDate() + " " + namaBulan[tgl.getMonth()] + " " + tgl.getFullYear();
  }

  function formatTglPendek(tgl) {
    var hari = String(tgl.getDate()).padStart(2, "0");
    var bulan = String(tgl.getMonth() + 1).padStart(2, "0");
    return hari + "/" + bulan + "/" + tgl.getFullYear();
  }

  function persen(angka, total) {
    if (total === 0) return 0;
    return Math.round(angka / total * 100);
  }

  function escapeHtml(s) {
    return String(s == null ? "" : s)
      .replace(/&/g, "&amp;").replace(/</g, "&lt;")
      .replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#39;");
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

  var laporan = null;

  function buatLaporan() {
    var mulai = new Date($("#mulai").value);
    var akhir = new Date($("#akhir").value);
    akhir.setHours(23, 59, 59);

    laporan = new LaporanSurat(
      semuaSurat,
      mulai,
      akhir,
      $("#jenis").value,
      $("#status").value
    );
    tampilLaporan();
  }

  function tampilLaporan() {
    var total = laporan.hitungTotal();
    var selesai = laporan.hitungStatus("selesai");
    var ditolak = laporan.hitungStatus("ditolak");

    $("#infoPeriode").textContent = total + " pengajuan · " +
      formatTglPanjang(laporan.getTglMulai()) + " — " + formatTglPanjang(laporan.getTglAkhir());

    $("#statTotal").textContent = total;
    $("#statSelesai").textContent = selesai;
    $("#statTolak").textContent = ditolak;
    $("#statProses").textContent = total - selesai - ditolak;
    $("#tagSelesai").textContent = persen(selesai, total) + "% selesai";
    $("#tagTolak").textContent = persen(ditolak, total) + "%";

    tampilGrafikBatang();
    tampilDonut(total);
    tampilRekap();
    tampilRincian(total);
  }

  function tampilGrafikBatang() {
    var data = laporan.generate();
    var mulai = laporan.getTglMulai();
    var akhir = laporan.getTglAkhir();

    var bulan = [];
    var tgl = new Date(mulai.getFullYear(), mulai.getMonth(), 1);
    while (tgl <= akhir) {
      bulan.push({ bulan: tgl.getMonth(), tahun: tgl.getFullYear(), jumlah: 0, tolak: 0 });
      tgl.setMonth(tgl.getMonth() + 1);
    }

    for (var i = 0; i < data.length; i++) {
      for (var j = 0; j < bulan.length; j++) {
        if (data[i].getTanggal().getMonth() === bulan[j].bulan &&
            data[i].getTanggal().getFullYear() === bulan[j].tahun) {
          bulan[j].jumlah++;
          if (data[i].getStatus() === "ditolak") bulan[j].tolak++;
        }
      }
    }

    var maks = 1;
    for (var k = 0; k < bulan.length; k++) {
      if (bulan[k].jumlah > maks) maks = bulan[k].jumlah;
    }

    var yAxis = $("#lapYAxis");
    yAxis.innerHTML = "";
    var steps = 4;
    for (var s = steps; s >= 0; s--) {
      var y = document.createElement("span");
      y.className = "y-label";
      y.textContent = String(Math.round(maks * s / steps));
      yAxis.appendChild(y);
    }

    var chart = $("#lapBarChart");
    chart.innerHTML = "";

    for (var b = 0; b < bulan.length; b++) {
      var diterima = bulan[b].jumlah - bulan[b].tolak;
      var isPeak = bulan[b].jumlah === maks;
      var col = document.createElement("div");
      col.className = "bar-col" + (isPeak ? " peak" : "");

      var group = document.createElement("div");
      group.className = "bar-group";

      var green = document.createElement("div");
      green.className = "bar-green";
      green.setAttribute("data-tip", "Diterima: " + diterima);
      green.style.height = (diterima / maks * 100) + "%";

      var red = document.createElement("div");
      red.className = "bar-red";
      red.setAttribute("data-tip", "Ditolak: " + bulan[b].tolak);
      red.style.height = (bulan[b].tolak / maks * 100) + "%";

      group.appendChild(green);
      group.appendChild(red);
      col.appendChild(group);

      var label = document.createElement("span");
      label.className = "bar-x";
      label.textContent = bulanPendek[bulan[b].bulan] + " " + String(bulan[b].tahun).slice(2);
      col.appendChild(label);

      chart.appendChild(col);
    }

    $("#lapTotalBulan").textContent = String(data.length);
    $("#lapTotalTolak").textContent = String(laporan.hitungStatus("ditolak"));
  }

  function tampilDonut(total) {
    var wrap = $("#lapDonut");
    var legend = $("#lapDonutLegend");
    var donutSize = 184;
    var centerPt = donutSize / 2;
    var labelRadius = 62;
    var gap = 0.6;
    var cumulative = 0;
    var stops = [];
    var i;

    for (i = 0; i < urutanStatus.length; i++) {
      var st = urutanStatus[i];
      var jumlah = laporan.hitungStatus(st);
      var pct = total === 0 ? 0 : jumlah / total * 100;
      var start = cumulative;
      var segEnd = cumulative + pct - gap;
      if (segEnd < start) segEnd = start;
      stops.push(statusInfo[st].warna + " " + start + "% " + segEnd + "%");
      stops.push("#ffffff " + segEnd + "% " + (cumulative + pct) + "%");
      cumulative += pct;
    }

    var donut = document.createElement("div");
    donut.className = "donut";
    donut.style.background = total === 0
      ? "conic-gradient(#e8efec 0% 100%)"
      : "conic-gradient(" + stops.join(", ") + ")";

    cumulative = 0;
    for (i = 0; i < urutanStatus.length; i++) {
      var st2 = urutanStatus[i];
      var jumlah2 = laporan.hitungStatus(st2);
      var pct2 = total === 0 ? 0 : jumlah2 / total * 100;
      var midPct = cumulative + pct2 / 2;
      var angle = midPct / 100 * 2 * Math.PI;
      var x = centerPt + labelRadius * Math.sin(angle);
      var y = centerPt - labelRadius * Math.cos(angle);
      var hoverZone = document.createElement("div");
      hoverZone.className = "donut-segment-hover";
      hoverZone.setAttribute("data-tip", statusInfo[st2].legend + ": " + jumlah2 + " (" + Math.round(pct2) + "%)");
      hoverZone.style.left = x + "px";
      hoverZone.style.top = y + "px";
      donut.appendChild(hoverZone);
      cumulative += pct2;
    }

    var center = document.createElement("div");
    center.className = "donut-center";
    var num = document.createElement("div");
    num.className = "donut-center-num";
    num.textContent = String(total);
    var cLabel = document.createElement("div");
    cLabel.className = "donut-center-label";
    cLabel.textContent = "Pengajuan";
    center.appendChild(num);
    center.appendChild(cLabel);

    wrap.innerHTML = "";
    wrap.appendChild(donut);
    wrap.appendChild(center);

    legend.innerHTML = "";
    for (i = 0; i < urutanStatus.length; i++) {
      var st3 = urutanStatus[i];
      var jumlah3 = laporan.hitungStatus(st3);
      var pct3 = total === 0 ? 0 : Math.round(jumlah3 / total * 100);

      var item = document.createElement("div");
      item.className = "donut-legend-item";

      var row = document.createElement("div");
      row.className = "donut-legend-row";

      var label = document.createElement("span");
      label.className = "donut-legend-label";
      var dot = document.createElement("span");
      dot.className = "donut-legend-dot";
      dot.style.background = statusInfo[st3].warna;
      label.appendChild(dot);
      label.appendChild(document.createTextNode(" " + statusInfo[st3].legend));

      var val = document.createElement("span");
      val.className = "donut-legend-val";
      val.textContent = jumlah3 + "  ·  " + pct3 + "%";

      row.appendChild(label);
      row.appendChild(val);
      item.appendChild(row);

      var bar = document.createElement("div");
      bar.className = "donut-legend-bar";
      var fill = document.createElement("div");
      fill.className = "donut-legend-bar-fill";
      fill.style.width = pct3 + "%";
      fill.style.background = statusInfo[st3].warna;
      bar.appendChild(fill);
      item.appendChild(bar);

      legend.appendChild(item);
    }
  }

  function tampilRekap() {
    var kelompok = laporan.kelompokPerJenis();
    var isi = "";

    for (var jenis in ikonJenis) {
      var list = kelompok[jenis];
      if (list == null) continue;

      var terbit = 0;
      var tolak = 0;
      for (var i = 0; i < list.length; i++) {
        if (list[i].getStatus() === "selesai") terbit++;
        if (list[i].getStatus() === "ditolak") tolak++;
      }
      var p = persen(terbit, list.length);

      isi += "<tr>";
      isi += '<td><div class="jenis-cell"><span class="jenis-icon"><i class="bi ' + ikonJenis[jenis] + '"></i></span>' + escapeHtml(jenis) + "</div></td>";
      isi += '<td class="cell-strong">' + list.length + "</td>";
      isi += '<td class="text-emerald">' + terbit + "</td>";
      isi += '<td class="text-rose">' + tolak + "</td>";
      isi += '<td><div class="rekap-progress"><div class="track"><span class="bar-fill" style="width:' + p + '%"></span></div><span class="pct">' + p + "%</span></div></td>";
      isi += "</tr>";
    }

    if (isi === "") {
      isi = '<tr><td colspan="5" class="table-empty">Tidak ada data pada periode ini</td></tr>';
    }

    $("#tabelRekap").innerHTML = isi;
  }

  function tampilRincian(total) {
    var data = laporan.generate();
    var tampil = data.slice(0, 12);
    var isi = "";

    for (var i = 0; i < tampil.length; i++) {
      var s = tampil[i];
      var st = statusInfo[s.getStatus()];

      isi += "<tr>";
      isi += '<td><span class="code-chip">' + escapeHtml(s.getKode()) + "</span></td>";
      isi += '<td><div class="person-cell"><span class="person-avatar">' + escapeHtml(s.getInisial()) + '</span><div><span class="person-name">' + escapeHtml(s.getNama()) + '</span><span class="person-sub">' + escapeHtml(s.getNik()) + "</span></div></div></td>";
      isi += "<td>" + escapeHtml(s.getJenis()) + "</td>";
      isi += "<td>" + formatTglPendek(s.getTanggal()) + "</td>";
      isi += '<td><span class="status-pill ' + s.getStatus() + '"><i class="bi ' + st.ikon + '"></i>' + st.label + "</span></td>";
      isi += '<td class="nomor-cell">' + (s.getNomor() === "-" ? "—" : escapeHtml(s.getNomor())) + "</td>";
      isi += "</tr>";
    }

    if (isi === "") {
      isi = '<tr><td colspan="6" class="table-empty">Tidak ada pengajuan yang cocok</td></tr>';
    }

    $("#tabelRincian").innerHTML = isi;
    $("#infoRincian").textContent = "Menampilkan " + tampil.length + " dari " + total + " pengajuan terbaru.";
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
    $("#filterForm").addEventListener("submit", function (e) {
      e.preventDefault();
      buatLaporan();
      toast("Filter diterapkan", "Laporan diperbarui sesuai periode terpilih.", "success");
    });

    $("#btnReset").addEventListener("click", function () {
      $("#mulai").value = "2026-06-01";
      $("#akhir").value = "2026-11-03";
      $("#jenis").value = "semua";
      $("#status").value = "semua";
      buatLaporan();
      toast("Filter direset", "Menampilkan seluruh data demo.");
    });

    $("#btnExcel").addEventListener("click", function (e) {
      e.preventDefault();
      if (!laporan) return;
      laporan.exportExcel();
      toast("Laporan berhasil diunduh", "File CSV laporan-surat.csv telah dibuat.", "success");
    });

    $("#btnPdf").addEventListener("click", function (e) {
      e.preventDefault();
      if (!laporan) return;
      laporan.exportPDF();
    });

    var btnOpen = $("#btnOpenDrawer");
    if (btnOpen) btnOpen.addEventListener("click", openDrawer);
    var backdrop = $("#drawerBackdrop");
    if (backdrop) backdrop.addEventListener("click", closeDrawer);

    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") closeDrawer();
    });
  }

  function init() {
    bindEvents();
    buatLaporan();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
