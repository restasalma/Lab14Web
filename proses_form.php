
<?php

require_once __DIR__ . '/class/Database.php';

$db = new Database();
$conn = $db->getConnection();

$nama = $_POST['nama'] ?? '';
$email = $_POST['email'] ?? '';

// Menyimpan data ke tabel users
$sql = "INSERT INTO users (nama, email) VALUES (?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $nama, $email);

if ($stmt->execute()) {
    echo "<h2>Data Berhasil Disimpan!</h2>";
    echo "Nama: " . htmlspecialchars($nama) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
} else {
    echo "Gagal menyimpan data: " . htmlspecialchars($stmt->error);
}

$stmt->close();

?>
