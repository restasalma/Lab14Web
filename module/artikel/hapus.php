<?php
$db = new Database();

// Mengambil ID artikel dari URL
$id = (int) ($_GET['id'] ?? 0);

// Mengambil data artikel
$artikel = $db->getArtikelById($id);

if (!$artikel) {
    echo "<p>Artikel tidak ditemukan.</p>";
} else {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        if ($db->deleteArtikel($id)) {
            header("Location: /lab13_php_oop/artikel/index");
            exit;
        } else {
            echo "<p>Artikel gagal dihapus.</p>";
        }
    }
?>

<h2>Hapus Artikel</h2>

<p>Apakah kamu yakin ingin menghapus artikel
<strong><?= htmlspecialchars($artikel['judul']); ?></strong>?</p>

<form method="POST">
    <button type="submit">Ya, Hapus</button>
    <a href="/lab10_php_oop/artikel/index">Batal</a>
</form>

<?php } ?>
