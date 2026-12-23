<?php
$db = new Database();

// Mengambil ID artikel dari URL
$id = (int) ($_GET['id'] ?? 0);

// Mengambil data artikel berdasarkan ID
$artikel = $db->getArtikelById($id);

$pesan = "";

if (!$artikel) {
    echo "<p>Artikel tidak ditemukan.</p>";
} else {

    // Proses memperbarui artikel
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $judul = trim($_POST["judul"] ?? "");
        $isi = trim($_POST["isi"] ?? "");

        if ($judul === "" || $isi === "") {
            $pesan = "Judul dan isi artikel wajib diisi.";
        } else {
            if ($db->updateArtikel($id, $judul, $isi)) {
                $pesan = "Artikel berhasil diperbarui!";

                // Mengambil data terbaru
                $artikel = $db->getArtikelById($id);
            } else {
                $pesan = "Artikel gagal diperbarui.";
            }
        }
    }
?>

<h2>Ubah Artikel</h2>

<p><?= htmlspecialchars($pesan); ?></p>

<form method="POST">
    <label>Judul Artikel:</label><br>
    <input type="text" name="judul"
        value="<?= htmlspecialchars($artikel['judul']); ?>" required>
    <br><br>

    <label>Isi Artikel:</label><br>
    <textarea name="isi" rows="5" required><?= htmlspecialchars($artikel['isi']); ?></textarea>
    <br><br>

    <button type="submit">Perbarui</button>
</form>

<?php } ?>
