<?php

require_once __DIR__ . '/class/database.php';

$db = new database();
$conn = $db->getConnection();

echo "Koneksi database berhasil!";

?>
