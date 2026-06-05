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

$id_lore     = isset($data['id_lore'])  ? (int)$data['id_lore'] : 0;
// BUG FIX: Sebelumnya field bernama 'konten', pastikan konsisten dengan main.js
$konten_baru = isset($data['konten'])   ? trim($data['konten']) : '';
$id_user     = $_SESSION['user_id'];

if ($id_lore <= 0 || empty($konten_baru)) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak valid atau konten kosong']);
    exit;
}

// Keamanan: user hanya bisa edit lore miliknya sendiri
$stmt = $pdo->prepare("UPDATE lores SET konten = ? WHERE id = ? AND id_user = ?");
if ($stmt->execute([$konten_baru, $id_lore, $id_user])) {
    // BUG FIX: Cek apakah benar ada baris yang terupdate
    if ($stmt->rowCount() > 0) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan atau bukan milik Anda']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate data']);
}
?>
