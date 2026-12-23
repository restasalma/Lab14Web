<?php
require_once __DIR__ . '/../config.php';

class Database
{
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->conn->connect_error) {
            die("Koneksi database gagal: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function getConnection()
    {
        return $this->conn;
    }

    // Mengambil semua artikel
    public function getAllArtikel()
    {
        $sql = "SELECT * FROM artikel ORDER BY id DESC";
        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Menambahkan artikel
    public function insertArtikel($judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $judul, $isi);

        return $stmt->execute();
    }

    // Mengambil satu artikel berdasarkan ID
    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Mengubah artikel
    public function updateArtikel($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
        );

        $stmt->bind_param("ssi", $judul, $isi, $id);

        return $stmt->execute();
    }

    // Menghapus artikel
    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // Mencari pengguna berdasarkan email
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    // Mendaftarkan pengguna baru
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);

        return $stmt->execute();
    }
}
?>
