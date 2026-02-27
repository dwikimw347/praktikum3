// =========================
// RIVERIA LJOS ALF UI JS
// =========================

// Helper: toast
function riveriaToast(title, message) {
  const toast = document.querySelector('[data-toast]');
  if (!toast) return;

  toast.querySelector('[data-toast-title]').textContent = title;
  toast.querySelector('[data-toast-msg]').textContent = message;

  toast.classList.add('show');
  clearTimeout(window.__riveriaToastTimer);
  window.__riveriaToastTimer = setTimeout(() => toast.classList.remove('show'), 2800);
}

// Live search for table rows
function initTableSearch() {
  const input = document.querySelector('[data-search]');
  const table = document.querySelector('[data-table]');
  const count = document.querySelector('[data-count]');
  if (!input || !table) return;

  const rows = Array.from(table.querySelectorAll('tbody tr'));

  function update() {
    const q = input.value.trim().toLowerCase();
    let visible = 0;

    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      const show = text.includes(q);
      row.style.display = show ? '' : 'none';
      if (show) visible++;
    });

    if (count) count.textContent = `${visible} tampil`;
  }

  input.addEventListener('input', update);
  update();
}

// Custom modal confirm for delete links
function initDeleteConfirmModal() {
  const modalBackdrop = document.querySelector('[data-modal-backdrop]');
  const modalMsg = document.querySelector('[data-modal-msg]');
  const btnCancel = document.querySelector('[data-modal-cancel]');
  const btnOk = document.querySelector('[data-modal-ok]');
  if (!modalBackdrop || !btnOk || !btnCancel) return;

  let pendingHref = null;

  function open(msg, href) {
    pendingHref = href;
    if (modalMsg) modalMsg.textContent = msg;
    modalBackdrop.classList.add('show');
  }

  function close() {
    pendingHref = null;
    modalBackdrop.classList.remove('show');
  }

  // intercept delete links: <a data-delete href="hapus.php?id=...">
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a[data-delete]');
    if (!a) return;

    e.preventDefault();
    const nama = a.getAttribute('data-nama') || 'data ini';
    open(`Yakin ingin menghapus ${nama}? Tindakan ini tidak bisa dibatalkan.`, a.getAttribute('href'));
  });

  btnCancel.addEventListener('click', close);
  modalBackdrop.addEventListener('click', (e) => {
    if (e.target === modalBackdrop) close();
  });

  btnOk.addEventListener('click', () => {
    if (!pendingHref) return close();
    window.location.href = pendingHref;
  });

  // esc closes modal
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') close();
  });
}

// Row click highlight (optional)
function initRowInteractions() {
  const table = document.querySelector('[data-table]');
  if (!table) return;

  table.addEventListener('click', (e) => {
    const tr = e.target.closest('tbody tr');
    if (!tr) return;

    table.querySelectorAll('tbody tr').forEach(r => r.style.outline = 'none');
    tr.style.outline = '1px solid rgba(77,227,255,.35)';
    tr.style.boxShadow = '0 0 22px rgba(77,227,255,.12)';
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initTableSearch();
  initDeleteConfirmModal();
  initRowInteractions();

  // Example toast (hapus kalau gak perlu)
  // riveriaToast("Riveria", "Selamat datang di tema Ljos Alf ✨");
});