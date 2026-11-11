(function () {
  "use strict";

  var MONTHS = {
    januari: 0, februari: 1, maret: 2, april: 3, mei: 4, juni: 5,
    juli: 6, agustus: 7, september: 8, oktober: 9, november: 10, desember: 11
  };

  function clean(value) {
    return String(value || "").replace(/\s+/g, " ").trim();
  }

  function parseDate(value) {
    var match = String(value || "").match(/(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/);
    if (!match) return new Date(0);
    var month = MONTHS[match[2].toLowerCase()];
    if (typeof month === "undefined") return new Date(0);
    return new Date(Number(match[3]), month, Number(match[1]));
  }

  function statusFromPill(pill) {
    if (!pill) return "semua";
    var text = pill.textContent.toLowerCase();
    if (text.indexOf("menunggu") !== -1) return "menunggu";
    if (text.indexOf("diteruskan") !== -1) return "diteruskan";
    if (text.indexOf("disetujui") !== -1) return "disetujui";
    if (text.indexOf("selesai") !== -1) return "selesai";
    if (text.indexOf("ditolak") !== -1) return "ditolak";
    return "semua";
  }

  function sortList(list, mode) {
    list.sort(function (a, b) {
      if (mode === "tanggal-asc") return a.data.date - b.data.date;
      if (mode === "nama-asc") return a.data.nama.localeCompare(b.data.nama, "id");
      if (mode === "jenis") return a.data.jenis.localeCompare(b.data.jenis, "id");
      if (mode === "status") {
        var order = { menunggu: 1, diteruskan: 2, disetujui: 3, selesai: 4, ditolak: 5 };
        return (order[a.data.status] - order[b.data.status]) || (b.data.date - a.data.date);
      }
      return b.data.date - a.data.date;
    });
  }

  function initTable() {
    var table = document.querySelector("table.app-table");
    if (!table) return;

    var tbody = table.tBodies[0];
    var rows = Array.prototype.slice.call(tbody.rows).filter(function (row) {
      return !row.classList.contains("filter-empty");
    });

    var search = document.querySelector("[data-search]");
    var jenisSelect = document.querySelector("[data-jenis]");
    var sortSelect = document.querySelector("[data-sort]");
    var tabs = Array.prototype.slice.call(document.querySelectorAll(".tab[data-filter]"));
    var footCount = document.querySelector("[data-foot-count]");
    var totalPill = document.querySelector("[data-total-pill]");

    rows.forEach(function (row) {
      var pill = row.querySelector(".pill");
      row.filterData = {
        id: clean(row.querySelector(".type-code") && row.querySelector(".type-code").textContent),
        jenis: clean(row.querySelector(".type-title") && row.querySelector(".type-title").textContent),
        nama: clean(row.querySelector(".person .nm") && row.querySelector(".person .nm").textContent),
        nik: clean(row.querySelector(".person .nik") && row.querySelector(".person .nik").textContent),
        date: parseDate(row.querySelector(".date-cell") && row.querySelector(".date-cell").textContent),
        status: statusFromPill(pill)
      };
      row.data = row.filterData;
    });

    var state = {
      q: "",
      jenis: "",
      status: "semua",
      sort: sortSelect ? sortSelect.value : "tanggal-desc"
    };

    function matches(row) {
      var data = row.filterData;
      if (state.status !== "semua" && data.status !== state.status) return false;
      if (state.jenis && data.jenis !== state.jenis) return false;
      if (!state.q) return true;
      var haystack = (data.id + " " + data.jenis + " " + data.nama + " " + data.nik).toLowerCase();
      return haystack.indexOf(state.q.toLowerCase()) !== -1;
    }

    function apply() {
      var visible = [];

      rows.forEach(function (row) {
        var show = matches(row);
        row.style.display = show ? "" : "none";
        if (show) visible.push({ el: row, data: row.filterData });
      });

      sortList(visible, state.sort);
      visible.forEach(function (item) {
        tbody.appendChild(item.el);
      });

      var empty = tbody.querySelector(".filter-empty");
      if (!visible.length) {
        if (!empty) {
          empty = document.createElement("tr");
          empty.className = "filter-empty";
          empty.innerHTML = '<td colspan="5" style="text-align:center;padding:24px;color:#93a29a;">Tidak ada data yang cocok.</td>';
          tbody.appendChild(empty);
        }
        empty.style.display = "";
      } else if (empty) {
        empty.style.display = "none";
      }

      tabs.forEach(function (tab) {
        var key = tab.getAttribute("data-filter");
        var count = key === "semua"
          ? rows.length
          : rows.filter(function (row) { return row.filterData.status === key; }).length;
        var badge = tab.querySelector(".n");
        if (badge) badge.textContent = count;
        tab.classList.toggle("active", key === state.status);
      });

      if (footCount) footCount.textContent = visible.length;
      if (totalPill) {
        totalPill.textContent = visible.length === rows.length
          ? rows.length + " total"
          : visible.length + " dari " + rows.length;
      }
    }

    if (search) {
      search.addEventListener("input", function () {
        state.q = search.value;
        apply();
      });
    }

    if (jenisSelect) {
      jenisSelect.addEventListener("change", function () {
        state.jenis = jenisSelect.value;
        apply();
      });
    }

    if (sortSelect) {
      sortSelect.addEventListener("change", function () {
        state.sort = sortSelect.value;
        apply();
      });
    }

    tabs.forEach(function (tab) {
      tab.addEventListener("click", function () {
        state.status = tab.getAttribute("data-filter");
        apply();
      });
    });

    apply();
  }

  function initArchive() {
    var grid = document.querySelector(".archive-grid");
    if (!grid) return;

    var cards = Array.prototype.slice.call(grid.querySelectorAll(".archive-card"));
    var search = document.querySelector("[data-search]");
    var jenisSelect = document.querySelector("[data-jenis]");
    var sortSelect = document.querySelector("[data-sort]");
    var totalPill = document.querySelector("[data-total-pill]");

    cards.forEach(function (card) {
      var firstMeta = card.querySelector(".meta-row");
      var firstText = firstMeta ? clean(firstMeta.textContent) : "";
      var dateMatch = firstText.match(/(\d{1,2})\s+[A-Za-z]+\s+\d{4}/);
      var nama = dateMatch ? clean(firstText.slice(0, dateMatch.index)) : firstText;

      card.filterData = {
        jenis: clean(card.querySelector(".archive-title") && card.querySelector(".archive-title").textContent),
        kode: clean(card.querySelector(".archive-code") && card.querySelector(".archive-code").textContent),
        nama: nama,
        text: clean(card.textContent),
        date: dateMatch ? parseDate(dateMatch[0]) : new Date(0)
      };
      card.data = card.filterData;
    });

    var state = {
      q: "",
      jenis: "",
      sort: sortSelect ? sortSelect.value : "tanggal-desc"
    };

    function matches(card) {
      if (state.jenis && card.filterData.jenis !== state.jenis) return false;
      if (!state.q) return true;
      return card.filterData.text.toLowerCase().indexOf(state.q.toLowerCase()) !== -1;
    }

    function apply() {
      var visible = [];

      cards.forEach(function (card) {
        var show = matches(card);
        card.style.display = show ? "" : "none";
        if (show) visible.push({ el: card, data: card.filterData });
      });

      sortList(visible, state.sort);
      visible.forEach(function (item) {
        grid.appendChild(item.el);
      });

      var empty = grid.querySelector(".archive-empty");
      if (!visible.length) {
        if (!empty) {
          empty = document.createElement("div");
          empty.className = "archive-empty";
          empty.style.gridColumn = "1 / -1";
          empty.style.textAlign = "center";
          empty.style.padding = "30px";
          empty.style.color = "#93a29a";
          empty.style.fontSize = "12px";
          empty.textContent = "Tidak ada arsip yang cocok.";
          grid.appendChild(empty);
        }
        empty.style.display = "";
      } else if (empty) {
        empty.style.display = "none";
      }

      if (totalPill) {
        totalPill.textContent = visible.length === cards.length
          ? visible.length + " arsip"
          : visible.length + " dari " + cards.length;
      }
    }

    if (search) {
      search.addEventListener("input", function () {
        state.q = search.value;
        apply();
      });
    }

    if (jenisSelect) {
      jenisSelect.addEventListener("change", function () {
        state.jenis = jenisSelect.value;
        apply();
      });
    }

    if (sortSelect) {
      sortSelect.addEventListener("change", function () {
        state.sort = sortSelect.value;
        apply();
      });
    }

    apply();
  }

  initTable();
  initArchive();
})();
