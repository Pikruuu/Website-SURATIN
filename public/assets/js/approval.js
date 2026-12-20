const applications = Array.isArray(window.SURATIN_APPROVALS) ? window.SURATIN_APPROVALS : [];

const statusInfo = {
  forwarded: ["Diteruskan ke Kades", "bi-send"],
  review: ["Menunggu Verifikasi", "bi-clock"],
  approved: ["Disetujui Kades", "bi-check-lg"],
  completed: ["Surat Selesai", "bi-check-circle"],
  rejected: ["Ditolak / Revisi", "bi-x-lg"]
};

function escapeHtml(s) {
  return String(s ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

function showToast(message) {
  const toast = document.getElementById("toast");
  if (!toast) return;
  toast.textContent = message;
  toast.classList.add("visible");
  window.clearTimeout(showToast.timeoutId);
  showToast.timeoutId = window.setTimeout(() => toast.classList.remove("visible"), 3000);
}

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
    const query = (search?.value || "").trim().toLocaleLowerCase("id");
    const filtered = applications.filter((application) => {
      const matchesFilter = activeFilter === "all" ||
        (activeFilter === "waiting" && application.status === "forwarded") ||
        application.status === activeFilter;
      const matchesQuery = `${application.kode} ${application.type} ${application.person} ${application.nik}`.toLocaleLowerCase("id").includes(query);
      return matchesFilter && matchesQuery;
    });

    tableBody.innerHTML = filtered.map((application) => {
      const [statusText, statusIcon] = statusInfo[application.status] || statusInfo.review;
      const canReview = application.status === "forwarded";
      const actionLabel = canReview ? "Tinjau" : "Lihat";
      const actionClass = canReview ? "button-primary" : "secondary";
      return `<tr>
        <td><div class="kind-cell"><span class="kind-icon"><i class="bi ${escapeHtml(application.icon)}"></i></span><span><strong>${escapeHtml(application.type)}</strong><small>${escapeHtml(application.kode)}</small></span></div></td>
        <td><div class="person-cell"><span class="avatar">${escapeHtml(application.initials)}</span><span><strong>${escapeHtml(application.person)}</strong><small>${escapeHtml(application.nik)}</small></span></div></td>
        <td>${escapeHtml(application.date)}</td>
        <td><span class="status-pill status-${escapeHtml(application.status)}"><i class="bi ${escapeHtml(statusIcon)}"></i>${escapeHtml(statusText)}</span></td>
        <td><a class="button table-action ${actionClass}" href="${escapeHtml(application.url)}"><i class="bi ${canReview ? "bi-shield-check" : "bi-eye"}"></i>${actionLabel}</a></td>
      </tr>`;
    }).join("");

    if (emptyState) emptyState.hidden = filtered.length !== 0;
    if (resultCount) resultCount.textContent = `Menampilkan ${filtered.length} dari ${applications.length} pengajuan`;
  }

  search?.addEventListener("input", renderRows);
  filterButtons.forEach((button) => {
    button.addEventListener("click", () => {
      activeFilter = button.dataset.filter;
      filterButtons.forEach((item) => item.classList.toggle("selected", item === button));
      renderRows();
    });
  });
  renderRows();
}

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
  const signatureInput = document.getElementById("signatureDataInput");
  let drawing = false;
  let hasSignature = false;

  function resizeCanvas() {
    const bounds = canvas.getBoundingClientRect();
    if (!bounds.width || !bounds.height) return;
    const image = hasSignature ? canvas.toDataURL("image/png") : "";
    const ratio = window.devicePixelRatio || 1;
    canvas.width = Math.round(bounds.width * ratio);
    canvas.height = Math.round(bounds.height * ratio);
    context.setTransform(ratio, 0, 0, ratio, 0, 0);
    context.lineWidth = 2.2;
    context.lineCap = "round";
    context.lineJoin = "round";
    context.strokeStyle = "#047857";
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
    context.lineTo(point.x + 0.01, point.y + 0.01);
    context.stroke();
    hasSignature = true;
  });

  canvas.addEventListener("pointermove", (event) => {
    if (!drawing) return;
    const point = getPoint(event);
    context.lineTo(point.x, point.y);
    context.stroke();
  });

  canvas.addEventListener("pointerup", () => {
    drawing = false;
  });

  canvas.addEventListener("pointercancel", () => {
    drawing = false;
  });

  document.getElementById("clearSignature")?.addEventListener("click", () => {
    context.clearRect(0, 0, canvas.width, canvas.height);
    hasSignature = false;
    if (signatureInput) signatureInput.value = "";
  });

  window.addEventListener("resize", resizeCanvas);
  resizeCanvas();

  document.getElementById("approveButton")?.addEventListener("click", (event) => {
    if (!hasSignature) {
      event.preventDefault();
      showToast("Tambahkan tanda tangan digital sebelum menyetujui.");
      return;
    }
    if (signatureInput) {
      signatureInput.value = canvas.toDataURL("image/png");
    }
  });

  document.getElementById("rejectButton")?.addEventListener("click", (event) => {
    const note = (document.getElementById("decisionNote")?.value || "").trim();
    if (note.length < 5) {
      event.preventDefault();
      document.getElementById("decisionNote")?.focus();
      showToast("Alasan penolakan wajib diisi minimal 5 karakter.");
    }
  });
}
