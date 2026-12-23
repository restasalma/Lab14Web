<h2>Daftar Artikel</h2>

<p>
    <a href="/lab13_php_oop/artikel/tambah">
        + Tambah Artikel
    </a>
</p>

<!-- Pencarian Artikel -->
<div style="margin-bottom: 15px;">
    <label for="searchArtikel">Cari Artikel:</label>

    <input
        type="text"
        id="searchArtikel"
        placeholder="Masukkan judul atau isi artikel..."
    >
</div>

<p id="infoArtikel"></p>

<!-- Tabel Artikel -->
<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul Artikel</th>
            <th>Isi Artikel</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody id="artikelTable">
        <tr>
            <td colspan="4">Memuat data artikel...</td>
        </tr>
    </tbody>
</table>

<!-- Pagination -->
<div id="pagination" style="margin-top: 15px;"></div>

<script src="/lab13_php_oop/assets/js/artikel-api.js"></script>