<?php
session_start();
require 'database/db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['status' => 'error', 'message' => 'Format data tidak valid']);
    exit;
}

// BUG FIX: Cast ke integer agar tidak bisa diisi string berbahaya
$id_lore = isset($data['id_lore']) ? (int)$data['id_lore'] : 0;
$id_user = $_SESSION['user_id'];

if ($id_lore <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
    exit;
}

// Keamanan: user hanya bisa hapus lore miliknya sendiri
$stmt = $pdo->prepare("DELETE FROM lores WHERE id = ? AND id_user = ?");
if ($stmt->execute([$id_lore, $id_user])) {
    // BUG FIX: Cek apakah benar ada baris yang terhapus
    if ($stmt->rowCount() > 0) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan atau bukan milik Anda']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data']);
}
?>
