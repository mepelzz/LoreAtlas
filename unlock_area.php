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

// 1. Ambil ID lokasi saja (Abaikan $cost dari client!)
$id_lokasi = isset($data['id_lokasi']) ? trim($data['id_lokasi']) : '';
$id_user   = $_SESSION['user_id'];

// 2. Cukup validasi ID lokasi
if (empty($id_lokasi)) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak valid: Lokasi belum dipilih']);
    exit;
}

// 3. Ambil unlock_cost mutlak dari DB
$checkLoc = $pdo->prepare("SELECT unlock_cost FROM locations WHERE id_lokasi = ?");
$checkLoc->execute([$id_lokasi]);
$loc = $checkLoc->fetch();

if (!$loc) {
    echo json_encode(['status' => 'error', 'message' => 'Lokasi tidak ditemukan di server']);
    exit;
}

// Inilah sumber kebenaran (Source of Truth)
$real_cost = (int)$loc['unlock_cost'];

// Cek XP user saat ini
$stmtUser = $pdo->prepare("SELECT xp FROM users WHERE id = ?");
$stmtUser->execute([$id_user]);
$currentXP = (int)$stmtUser->fetchColumn();

// Cek apakah XP mencukupi
if ($currentXP < $real_cost) {
    echo json_encode([
        'status'  => 'error',
        'message' => "XP tidak cukup. Dibutuhkan {$real_cost} XP, kamu punya {$currentXP} XP."
    ]);
    exit;
}

// Kurangi XP user
// Kurangi XP user
$newXP = $currentXP - $real_cost;
$pdo->prepare("UPDATE users SET xp = ? WHERE id = ?")->execute([$newXP, $id_user]);

// SIMPAN BUKTI PEMBELIAN KE TABEL RELASI BARU
$simpanUnlock = $pdo->prepare("INSERT IGNORE INTO user_unlocked_locations (id_user, id_lokasi) VALUES (?, ?)");
$simpanUnlock->execute([$id_user, $id_lokasi]);

echo json_encode([
    'status'  => 'success',
    'new_xp'  => $newXP,
    'message' => "Area berhasil dibuka!"
]);
?>