<?php
session_start();
require 'database/db_connect.php';

// BUG FIX: Tambahkan pengecekan session - endpoint ini seharusnya
//          tidak bisa diakses publik tanpa login
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak']);
    exit;
}

$stmt = $pdo->query("SELECT * FROM locations");
$locations = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $locations[$row['id_lokasi']] = [
        'title'      => $row['nama_lokasi'],
        'description'=> $row['deskripsi'],
        'unlockCost' => $row['unlock_cost']
    ];
}

header('Content-Type: application/json');
echo json_encode($locations);
?>
