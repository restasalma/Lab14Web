<?php
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = new Database();

// Mengambil data artikel dengan pencarian dan pagination (GET)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $conn = $db->getConnection();

    // Mengambil kata kunci pencarian
    $keyword = trim($_GET['q'] ?? '');

    // Mengatur halaman dan jumlah artikel
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $limit = 2;
    $offset = ($page - 1) * $limit;

    // Menyiapkan kata kunci pencarian
    $search = "%" . $keyword . "%";

    // Menghitung jumlah seluruh artikel yang cocok
    $countStmt = $conn->prepare(
        "SELECT COUNT(*) AS total
         FROM artikel
         WHERE judul LIKE ? OR isi LIKE ?"
    );

    $countStmt->bind_param("ss", $search, $search);
    $countStmt->execute();

    $total = (int) $countStmt->get_result()->fetch_assoc()['total'];

    // Mengambil artikel sesuai halaman
    $stmt = $conn->prepare(
        "SELECT id, judul, isi
         FROM artikel
         WHERE judul LIKE ? OR isi LIKE ?
         ORDER BY id DESC
         LIMIT ? OFFSET ?"
    );

    $stmt->bind_param("ssii", $search, $search, $limit, $offset);
    $stmt->execute();

    $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Menghitung jumlah halaman
    $totalPages = (int) ceil($total / $limit);

    echo json_encode([
        'success' => true,
        'data' => $data,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'totalPages' => $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE);

    exit;
}


    // Menambahkan artikel (POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);

        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ]);
            exit;
        }

        $berhasil = $db->insertArtikel($judul, $isi);

        if ($berhasil) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ]);
        }

        exit;
    }

    // Method selain GET dan POST
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);

} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
