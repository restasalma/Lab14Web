<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi artikel wajib diisi.";
    } else {
        $db = new database();

        if ($db->insertArtikel($judul, $isi)) {
            $pesan = "Artikel berhasil disimpan!";
        } else {
            $pesan = "Artikel gagal disimpan.";
        }
    }
}
?>

<h2>Tambah Artikel</h2>

<p><?= htmlspecialchars($pesan); ?></p>

<form method="POST">
    <label>Judul Artikel:</label><br>
    <input type="text" name="judul" required>
    <br><br>

    <label>Isi Artikel:</label><br>
    <textarea name="isi" rows="5" required></textarea>
    <br><br>

    <button type="submit">Simpan</button>
</form>
