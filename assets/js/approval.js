const applications = [
  { id: "SRT-2026-0006", type: "Surat Pengantar KTP", person: "Nur Halimah", initials: "NH", nik: "3201010101010007", date: "31 Oktober 2026", status: "forwarded", icon: "bi-person-vcard" },
  { id: "SRT-2026-0007", type: "Surat Keterangan Usaha", person: "Dewi Lestari", initials: "DL", nik: "3201010101010005", date: "29 Oktober 2026", status: "forwarded", icon: "bi-briefcase" },
  { id: "SRT-2026-0008", type: "Surat Keterangan Domisili", person: "Agus Pratama", initials: "AP", nik: "3201010101010006", date: "24 Oktober 2026", status: "forwarded", icon: "bi-house" },
  { id: "SRT-2026-0020", type: "Surat Keterangan Tidak Mampu", person: "Nur Halimah", initials: "NH", nik: "3201010101010007", date: "3 November 2026", status: "review", icon: "bi-heart" },
  { id: "SRT-2026-0004", type: "Surat Keterangan Domisili", person: "Dewi Lestari", initials: "DL", nik: "3201010101010005", date: "2 November 2026", status: "review", icon: "bi-house" },
  { id: "SRT-2026-0003", type: "Surat Keterangan Pindah", person: "Budi Santoso", initials: "BS", nik: "3201010101010001", date: "1 November 2026", status: "review", icon: "bi-geo-alt" },
  { id: "SRT-2026-0005", type: "Surat Keterangan Tidak Mampu", person: "Agus Pratama", initials: "AP", nik: "3201010101010006", date: "31 Oktober 2026", status: "review", icon: "bi-heart" },
  { id: "SRT-2026-0009", type: "Surat Keterangan Pindah", person: "Nur Halimah", initials: "NH", nik: "3201010101010007", date: "27 Oktober 2026", status: "approved", icon: "bi-geo-alt" },
  { id: "SRT-2026-0010", type: "Surat Pengantar KTP", person: "Budi Santoso", initials: "BS", nik: "3201010101010001", date: "21 Oktober 2026", status: "approved", icon: "bi-person-vcard" },
  { id: "SRT-2026-0018", type: "Surat Keterangan Domisili", person: "Dewi Lestari", initials: "DL", nik: "3201010101010005", date: "6 Oktober 2026", status: "completed", icon: "bi-house" },
  { id: "SRT-2026-0019", type: "Surat Pengantar KTP", person: "Agus Pratama", initials: "AP", nik: "3201010101010006", date: "21 September 2026", status: "completed", icon: "bi-person-vcard" },
  { id: "SRT-2026-0002", type: "Surat Keterangan Usaha", person: "Budi Santoso", initials: "BS", nik: "3201010101010001", date: "6 September 2026", status: "completed", icon: "bi-briefcase" },
  { id: "SRT-2026-0013", type: "Surat Keterangan Domisili", person: "Nur Halimah", initials: "NH", nik: "3201010101010007", date: "27 Agustus 2026", status: "completed", icon: "bi-house" },
  { id: "SRT-2026-0014", type: "Surat Pengantar KTP", person: "Dewi Lestari", initials: "DL", nik: "3201010101010005", date: "12 Agustus 2026", status: "completed", icon: "bi-person-vcard" },
  { id: "SRT-2026-0001", type: "Surat Keterangan Domisili", person: "Budi Santoso", initials: "BS", nik: "3201010101010001", date: "28 Juli 2026", status: "completed", icon: "bi-house" },
  { id: "SRT-2026-0015", type: "Surat Keterangan Pindah", person: "Agus Pratama", initials: "AP", nik: "3201010101010006", date: "8 Juli 2026", status: "completed", icon: "bi-geo-alt" },
  { id: "SRT-2026-0016", type: "Surat Keterangan Usaha", person: "Nur Halimah", initials: "NH", nik: "3201010101010007", date: "8 Juni 2026", status: "completed", icon: "bi-briefcase" },
  { id: "SRT-2026-0011", type: "Surat Keterangan Tidak Mampu", person: "Dewi Lestari", initials: "DL", nik: "3201010101010005", date: "9 Oktober 2026", status: "rejected", icon: "bi-heart" },
  { id: "SRT-2026-0012", type: "Surat Keterangan Usaha", person: "Agus Pratama", initials: "AP", nik: "3201010101010006", date: "24 September 2026", status: "rejected", icon: "bi-briefcase" },
  { id: "SRT-2026-0017", type: "Surat Keterangan Domisili", person: "Budi Santoso", initials: "BS", nik: "3201010101010001", date: "27 Mei 2026", status: "rejected", icon: "bi-house" }
];

const statusInfo = {
  forwarded: ["Diteruskan ke Kades", "bi-send"],
  review: ["Menunggu Verifikasi", "bi-clock"],
  approved: ["Disetujui Kades", "bi-check-lg"],
  completed: ["Surat Selesai", "bi-check-circle"],
  rejected: ["Ditolak / Revisi", "bi-x-lg"]
};

function showToast(message) {
  const toast = document.getElementById("toast");
  if (!toast) return;
  toast.textContent = message;
  toast.classList.add("visible");
  window.clearTimeout(showToast.timeoutId);
  showToast.timeoutId = window.setTimeout(() => toast.classList.remove("visible"), 2800);
}

document.querySelectorAll("[data-toast]").forEach((element) => {
  element.addEventListener("click", (event) => {
    if (element.tagName === "A") event.preventDefault();
    showToast(element.dataset.toast);
  });
});

const sidebar = document.getElementById("sidebar");
const scrim = document.getElementById("sidebarScrim");
document.getElementById("menuToggle")?.addEventListener("click", () => {
  sidebar?.classList.toggle("open");
  scrim?.classList.toggle("visible");
});
scrim?.addEventListener("click", () => {
  sidebar?.classList.remove("open");
  scrim.classList.remove("visible");
});

document.getElementById("themeToggle")?.addEventListener("click", (event) => {
  document.body.classList.toggle("dark");
  const icon = event.currentTarget.querySelector("i");
  if (icon) icon.className = document.body.classList.contains("dark") ? "bi bi-sun" : "bi bi-moon";
});

const tableBody = document.getElementById("approvalRows");
if (tableBody) {
  const search = document.getElementById("searchInput");
  const emptyState = document.getElementById("emptyState");
  const resultCount = document.getElementById("resultCount");
  const filterButtons = [...document.querySelectorAll(".filter-button")];
  let activeFilter = "all";

  function renderRows() {
    const query = search.value.trim().toLocaleLowerCase("id");
    const filtered = applications.filter((application) => {
      const matchesFilter = activeFilter === "all" ||
        (activeFilter === "waiting" && application.status === "forwarded") ||
        application.status === activeFilter;
      const matchesQuery = `${application.id} ${application.type} ${application.person} ${application.nik}`.toLocaleLowerCase("id").includes(query);
      return matchesFilter && matchesQuery;
    });

    tableBody.innerHTML = filtered.map((application) => {
      const [statusText, statusIcon] = statusInfo[application.status];
      const canReview = application.status === "forwarded";
      const actionLabel = canReview ? "Tinjau" : "Lihat";
      const actionClass = canReview ? "button-primary" : "secondary";
      return `<tr>
        <td><div class="kind-cell"><span class="kind-icon"><i class="bi ${application.icon}"></i></span><span><strong>${application.type}</strong><small>${application.id}</small></span></div></td>
        <td><div class="person-cell"><span class="avatar">${application.initials}</span><span><strong>${application.person}</strong><small>${application.nik}</small></span></div></td>
        <td>${application.date}</td>
        <td><span class="status-pill status-${application.status}"><i class="bi ${statusIcon}"></i>${statusText}</span></td>
        <td><a class="button table-action ${actionClass}" href="tinjau-approval.html?id=${encodeURIComponent(application.id)}"><i class="bi ${canReview ? "bi-shield-check" : "bi-eye"}"></i>${actionLabel}</a></td>
      </tr>`;
    }).join("");
    emptyState.hidden = filtered.length !== 0;
    resultCount.textContent = `Menampilkan ${filtered.length} dari ${applications.length} pengajuan`;
  }

  search.addEventListener("input", renderRows);
  filterButtons.forEach((button) => {
    button.addEventListener("click", () => {
      activeFilter = button.dataset.filter;
      filterButtons.forEach((item) => item.classList.toggle("selected", item === button));
      renderRows();
    });
  });
  renderRows();
}

document.getElementById("printButton")?.addEventListener("click", () => window.print());

const previewModal = document.getElementById("previewModal");
function closePreview() {
  if (previewModal) previewModal.hidden = true;
}
document.getElementById("previewButton")?.addEventListener("click", () => {
  if (previewModal) previewModal.hidden = false;
});
document.getElementById("closePreview")?.addEventListener("click", closePreview);
document.getElementById("donePreview")?.addEventListener("click", closePreview);
previewModal?.addEventListener("click", (event) => {
  if (event.target === previewModal) closePreview();
});
document.addEventListener("keydown", (event) => {
  if (event.key === "Escape") closePreview();
});

const canvas = document.getElementById("signatureCanvas");
if (canvas) {
  const context = canvas.getContext("2d");
  let drawing = false;
  let hasSignature = false;

  function resizeCanvas() {
    const bounds = canvas.getBoundingClientRect();
    if (!bounds.width || !bounds.height) return;
    const image = hasSignature ? canvas.toDataURL() : "";
    const ratio = window.devicePixelRatio || 1;
    canvas.width = Math.round(bounds.width * ratio);
    canvas.height = Math.round(bounds.height * ratio);
    context.setTransform(ratio, 0, 0, ratio, 0, 0);
    context.lineWidth = 2.2;
    context.lineCap = "round";
    context.lineJoin = "round";
    context.strokeStyle = "#00d88b";
    if (image) {
      const saved = new Image();
      saved.onload = () => context.drawImage(saved, 0, 0, bounds.width, bounds.height);
      saved.src = image;
    }
  }

  function getPoint(event) {
    const bounds = canvas.getBoundingClientRect();
    return { x: event.clientX - bounds.left, y: event.clientY - bounds.top };
  }

  canvas.addEventListener("pointerdown", (event) => {
    event.preventDefault();
    drawing = true;
    canvas.setPointerCapture(event.pointerId);
    const point = getPoint(event);
    context.beginPath();
    context.moveTo(point.x, point.y);
    context.lineTo(point.x + .01, point.y + .01);
    context.stroke();
    hasSignature = true;
  });
  canvas.addEventListener("pointermove", (event) => {
    if (!drawing) return;
    const point = getPoint(event);
    context.lineTo(point.x, point.y);
    context.stroke();
  });
  canvas.addEventListener("pointerup", () => { drawing = false; });
  canvas.addEventListener("pointercancel", () => { drawing = false; });
  document.getElementById("clearSignature")?.addEventListener("click", () => {
    context.clearRect(0, 0, canvas.width, canvas.height);
    hasSignature = false;
  });
  window.addEventListener("resize", resizeCanvas);
  resizeCanvas();

  document.getElementById("approveButton")?.addEventListener("click", () => {
    if (!hasSignature) {
      showToast("Tambahkan tanda tangan digital sebelum menyetujui.");
      return;
    }
    showToast("Surat SRT-2026-0006 berhasil disetujui dan ditandatangani (demo).");
  });
  document.getElementById("rejectButton")?.addEventListener("click", () => {
    const note = document.getElementById("decisionNote").value.trim();
    if (!note) {
      document.getElementById("decisionNote").focus();
      showToast("Alasan penolakan wajib diisi.");
      return;
    }
    showToast("Pengajuan ditolak dan dikembalikan untuk revisi (demo).");
  });
}
