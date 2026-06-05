<?php
session_start();
require 'database/db_connect.php';

// Pengecekan session aman
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak']);
    exit;
}

$stmt = $pdo->query("SELECT * FROM locations");
$locations = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $locations[$row['id_lokasi']] = [
        'title'       => $row['nama_lokasi'],
        'description' => $row['deskripsi'],
        'is_locked'   => (int)$row['is_locked'],   // WAJIB ADA
        'unlock_cost' => (int)$row['unlock_cost'], // WAJIB ADA (pakai underscore)
        'unlockCost'  => (int)$row['unlock_cost']  // Cadangan JS lama
    ];
}

header('Content-Type: application/json');
echo json_encode($locations);
?>