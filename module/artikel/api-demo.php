<h2>Daftar Artikel dari API</h2>

<form id="form-artikel">
    <label>Judul Artikel</label><br>
    <input type="text" id="judul" required>
    <br><br>

    <label>Isi Artikel</label><br>
    <textarea id="isi" required></textarea>
    <br><br>

    <button type="submit">Simpan Artikel</button>
</form>

<p id="pesan-api" aria-live="polite"></p>

<hr>

<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<script src="/lab12_php_oop/assets/js/artikel-api.js" defer></script>
