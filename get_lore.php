<?php
session_start();
require 'database/db_connect.php';

// BUG FIX: Tambahkan pengecekan session - endpoint ini seharusnya hanya
//          bisa diakses oleh user yang sudah login
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak']);
    exit;
}

// BUG FIX: Validasi dan sanitasi parameter id_lokasi
$id_lokasi = isset($_GET['id_lokasi']) ? trim($_GET['id_lokasi']) : '';
$current_user_id = $_SESSION['user_id'];

if (empty($id_lokasi)) {
    header('Content-Type: application/json');
    echo json_encode(['current_user_id' => $current_user_id, 'lores' => []]);
    exit;
}

$stmt = $pdo->prepare("
    SELECT lores.*, users.username 
    FROM lores 
    JOIN users ON lores.id_user = users.id 
    WHERE lores.id_lokasi = ? 
    ORDER BY lores.created_at DESC
");
$stmt->execute([$id_lokasi]);
$lores = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode([
    'current_user_id' => $current_user_id,
    'lores' => $lores
]);
?>
