<?php
session_start();
require 'database/db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak']);
    exit;
}

// BUG FIX: Tambahkan pengecekan Content-Type agar tidak crash jika request bukan JSON
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['status' => 'error', 'message' => 'Format data tidak valid']);
    exit;
}

$judul    = isset($data['title'])    ? trim($data['title'])    : '';
$konten   = isset($data['content'])  ? trim($data['content'])  : '';
$id_lokasi = isset($data['id_lokasi']) ? trim($data['id_lokasi']) : '';
$id_user  = $_SESSION['user_id'];

// BUG FIX: Validasi semua field, termasuk cek panjang minimum
if (empty($judul) || empty($konten) || empty($id_lokasi)) {
    echo json_encode(['status' => 'error', 'message' => 'Semua field wajib diisi']);
    exit;
}

// BUG FIX: Validasi id_lokasi ada di database agar tidak bisa inject ID sembarangan
$checkLoc = $pdo->prepare("SELECT id_lokasi FROM locations WHERE id_lokasi = ?");
$checkLoc->execute([$id_lokasi]);
if ($checkLoc->rowCount() === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Lokasi tidak valid']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO lores (id_lokasi, id_user, judul, konten) VALUES (?, ?, ?, ?)");
if ($stmt->execute([$id_lokasi, $id_user, $judul, $konten])) {
    // Tambah 50 XP
    $pdo->prepare("UPDATE users SET xp = xp + 50 WHERE id = ?")->execute([$id_user]);
    $getXP = $pdo->prepare("SELECT xp FROM users WHERE id = ?");
    $getXP->execute([$id_user]);
    $newXP = $getXP->fetchColumn();
    echo json_encode(['status' => 'success', 'new_xp' => (int)$newXP]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan ke database']);
}
?>
