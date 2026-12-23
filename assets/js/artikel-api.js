// Daftar artikel: pencarian + pagination AJAX
const BASE_URL = '/lab13_php_oop';
const API_URL = `${BASE_URL}/api/artikel-list.php`;
// Sesuaikan jika alamat edit/hapus di proyek Anda berbeda
const URL_UBAH = (id) => `${BASE_URL}/artikel/ubah?id=${encodeURIComponent(id)}`;
const URL_HAPUS = (id) => `${BASE_URL}/artikel/hapus?id=${encodeURIComponent(id)}`;

const searchInput = document.getElementById('searchArtikel');
const infoElement = document.getElementById('infoArtikel');
const tableBody = document.getElementById('artikelTable');
const paginationBox = document.getElementById('pagination');

let debounceTimer = null;
let controller = null;

async function loadArtikel(page = 1) {
  // Batalkan request lama agar tidak menimpa hasil terbaru
  if (controller) controller.abort();
  controller = new AbortController();

  infoElement.textContent = 'Memuat data...';

  const params = new URLSearchParams({
    q: searchInput.value.trim(),
    page: String(page)
  });

  try {
    const response = await fetch(`${API_URL}?${params}`, { signal: controller.signal });
    if (!response.ok) throw new Error(`HTTP ${response.status}`);

    const result = await response.json();
    if (!result.success) throw new Error(result.message || 'Permintaan gagal');

    renderTable(result.data, result.pagination);
    renderPagination(result.pagination);
    infoElement.textContent = `${result.pagination.total} artikel ditemukan.`;
  } catch (error) {
    if (error.name === 'AbortError') return;
    showMessage('Data gagal dimuat.');
    paginationBox.replaceChildren();
    infoElement.textContent = 'Terjadi kesalahan saat mengambil data.';
    console.error(error);
  }
}

function showMessage(text) {
  const row = document.createElement('tr');
  const cell = document.createElement('td');
  cell.colSpan = 4;
  cell.textContent = text;
  row.append(cell);
  tableBody.replaceChildren(row);
}

function createCell(text) {
  const cell = document.createElement('td');
  cell.textContent = text; // aman: tidak dibaca sebagai HTML
  return cell;
}

function createLink(text, href) {
  const link = document.createElement('a');
  link.textContent = text;
  link.href = href;
  return link;
}

function renderTable(items, info) {
  if (items.length === 0) {
    showMessage('Data tidak ditemukan.');
    return;
  }

  const start = (info.page - 1) * info.limit;

  const rows = items.map((item, index) => {
    const row = document.createElement('tr');
    const aksi = document.createElement('td');
    const hapus = createLink('Hapus', URL_HAPUS(item.id));

    hapus.addEventListener('click', (event) => {
      if (!confirm('Yakin ingin menghapus artikel ini?')) event.preventDefault();
    });

    aksi.append(createLink('Ubah', URL_UBAH(item.id)), ' | ', hapus);
    row.append(createCell(start + index + 1), createCell(item.judul), createCell(item.isi), aksi);
    return row;
  });

  tableBody.replaceChildren(...rows);
}

function createButton(text, disabled, page) {
  const button = document.createElement('button');
  button.type = 'button';
  button.textContent = text;
  button.disabled = disabled;
  button.addEventListener('click', () => loadArtikel(page));
  return button;
}

function renderPagination(info) {
  paginationBox.replaceChildren();
  if (info.totalPages <= 1) return;

  const label = document.createElement('span');
  label.textContent = ` Halaman ${info.page} dari ${info.totalPages} `;

  paginationBox.append(
    createButton('Sebelumnya', info.page <= 1, info.page - 1),
    label,
    createButton('Berikutnya', info.page >= info.totalPages, info.page + 1)
  );
}

searchInput.addEventListener('input', () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => loadArtikel(1), 350);
});

loadArtikel(1);