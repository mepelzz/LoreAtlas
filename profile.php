<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require 'database/db_connect.php';

$id_user = $_SESSION['user_id'];
$pesan_error  = '';
$pesan_sukses = '';

// PROSES GANTI USERNAME
if (isset($_POST['action']) && $_POST['action'] === 'ganti_username') {
    $username_baru = trim($_POST['username_baru']);
    if (empty($username_baru)) {
        $pesan_error = "Username tidak boleh kosong.";
    } elseif ($username_baru === $_SESSION['username']) {
        $pesan_error = "Username baru sama dengan username saat ini.";
    } else {
        $cek = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $cek->execute([$username_baru, $id_user]);
        if ($cek->rowCount() > 0) {
            $pesan_error = "Username tersebut sudah digunakan Explorer lain.";
        } else {
            $pdo->prepare("UPDATE users SET username = ? WHERE id = ?")->execute([$username_baru, $id_user]);
            $_SESSION['username'] = $username_baru;
            $pesan_sukses = "Username berhasil diubah menjadi <strong>" . htmlspecialchars($username_baru) . "</strong>.";
        }
    }
}

// PROSES GANTI PASSWORD
if (isset($_POST['action']) && $_POST['action'] === 'ganti_password') {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi    = $_POST['konfirmasi'];

    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$id_user]);
    $hash_lama = $stmt->fetchColumn();

    if (!password_verify($password_lama, $hash_lama)) {
        $pesan_error = "Password lama salah.";
    } elseif (strlen($password_baru) < 6) {
        $pesan_error = "Password baru minimal 6 karakter.";
    } elseif ($password_baru !== $konfirmasi) {
        $pesan_error = "Konfirmasi password tidak cocok.";
    } else {
        $hash_baru = password_hash($password_baru, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hash_baru, $id_user]);
        $pesan_sukses = "Password berhasil diperbarui.";
    }
}

// AMBIL DATA PROFIL & STATISTIK
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id_user]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$currentXP    = $user['xp'] ?? 0;
$currentLevel = floor($currentXP / 100) + 1;
$xpProgress   = $currentXP % 100;
$isAdmin      = ($user['role'] ?? 'member') === 'admin';

$totalLore = $pdo->prepare("SELECT COUNT(*) FROM lores WHERE id_user = ?");
$totalLore->execute([$id_user]);
$totalLore = (int)$totalLore->fetchColumn();

$totalVerified = $pdo->prepare("SELECT COUNT(*) FROM lores WHERE id_user = ? AND status = 'VERIFIED'");
$totalVerified->execute([$id_user]);
$totalVerified = (int)$totalVerified->fetchColumn();

$rankStmt = $pdo->prepare("SELECT COUNT(*) + 1 FROM users WHERE xp > ? AND role = 'member'");
$rankStmt->execute([$currentXP]);
$rank = (int)$rankStmt->fetchColumn();

$riwayat = $pdo->prepare("
    SELECT lores.*, locations.nama_lokasi
    FROM lores
    JOIN locations ON lores.id_lokasi = locations.id_lokasi
    WHERE lores.id_user = ?
    ORDER BY lores.created_at DESC
    LIMIT 10
");
$riwayat->execute([$id_user]);
$riwayat = $riwayat->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Explorer - Lore Atlas</title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body class="profile-body">
<?php include 'navbar.php'; ?>
<div class="profile-container">

    <header class="crud-header">
        <div>
            <h1>Profil Explorer</h1>
            <p>Data diri dan rekam jejak anomali Anda di Fasilitas Riset.</p>
        </div>
        <a href="loreatlas.php" class="btn-back">Kembali ke Peta</a>
    </header>

    <?php if ($pesan_error): ?>
        <div class="alert alert-error"><?php echo $pesan_error; ?></div>
    <?php endif; ?>
    <?php if ($pesan_sukses): ?>
        <div class="alert alert-success"><?php echo $pesan_sukses; ?></div>
    <?php endif; ?>

    <div class="profile-grid">

        <!-- KOLOM KIRI -->
        <div class="profile-left">

            <div class="crud-card profile-identity-card">
                <div class="profile-avatar-wrap">
                    <div class="profile-avatar-xl <?php echo $isAdmin ? 'avatar-admin' : ''; ?>">
                        <?php echo strtoupper(substr($user['username'], 0, 2)); ?>
                    </div>
                </div>
                <h2 class="profile-name">
                    <?php echo htmlspecialchars($user['username']); ?>
                    <?php if ($isAdmin): ?><span class="role-badge-admin">ADMIN</span><?php endif; ?>
                </h2>
                <p class="profile-role-text"><?php echo $isAdmin ? 'Administrator' : 'Explorer'; ?></p>
                <div class="profile-level-box">
                    <div class="profile-level-info">
                        <span>Level <?php echo $currentLevel; ?></span>
                        <span><?php echo $xpProgress; ?> / 100 XP</span>
                    </div>
                    <div class="progress-bar-bg">
                        <div class="progress-bar-fill" style="width: <?php echo $xpProgress; ?>%"></div>
                    </div>
                    <p class="profile-total-xp">Total XP: <strong><?php echo $currentXP; ?></strong></p>
                </div>
            </div>

            <div class="crud-card">
                <h2>Statistik</h2>
                <div class="profile-stats-grid">
                    <div class="profile-stat-item">
                        <span class="profile-stat-num"><?php echo $totalLore; ?></span>
                        <span class="profile-stat-label">Total Lore</span>
                    </div>
                    <div class="profile-stat-item">
                        <span class="profile-stat-num" style="color:#34d399;"><?php echo $totalVerified; ?></span>
                        <span class="profile-stat-label">Terverifikasi</span>
                    </div>
                    <div class="profile-stat-item">
                        <span class="profile-stat-num" style="color:#f59e0b;"><?php echo $totalLore - $totalVerified; ?></span>
                        <span class="profile-stat-label">Pending</span>
                    </div>
                    <?php if (!$isAdmin): ?>
                    <div class="profile-stat-item">
                        <span class="profile-stat-num" style="color:#a78bfa;">#<?php echo $rank; ?></span>
                        <span class="profile-stat-label">Peringkat</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="crud-card">
                <h2>Ganti Username</h2>
                <form method="POST" class="crud-form">
                    <input type="hidden" name="action" value="ganti_username">
                    <div class="form-group-crud">
                        <label>Username Baru</label>
                        <input type="text" name="username_baru" required
                               placeholder="<?php echo htmlspecialchars($user['username']); ?>"
                               autocomplete="off">
                    </div>
                    <button type="submit" class="btn-submit-crud" style="background:#7c3aed;">Simpan Username</button>
                </form>
            </div>

            <div class="crud-card">
                <h2>Ganti Password</h2>
                <form method="POST" class="crud-form">
                    <input type="hidden" name="action" value="ganti_password">
                    <div class="form-group-crud">
                        <label>Password Lama</label>
                        <input type="password" name="password_lama" required>
                    </div>
                    <div class="form-group-crud">
                        <label>Password Baru <span style="color:#64748b;font-weight:normal;">(min. 6 karakter)</span></label>
                        <input type="password" name="password_baru" required minlength="6">
                    </div>
                    <div class="form-group-crud">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="konfirmasi" required minlength="6">
                    </div>
                    <button type="submit" class="btn-submit-crud" style="background:#0891b2;">Perbarui Password</button>
                </form>
            </div>

        </div>

        <!-- KOLOM KANAN: RIWAYAT LORE -->
        <div class="profile-right">
            <div class="crud-card">
                <h2>Riwayat Catatan (10 Terbaru)</h2>
                <?php if (count($riwayat) === 0): ?>
                    <p style="color:#64748b;font-style:italic;text-align:center;padding:2rem 0;">
                        Belum ada catatan. Mulai jelajahi peta dan submit lore pertamamu!
                    </p>
                <?php else: ?>
                    <div class="riwayat-list">
                        <?php foreach ($riwayat as $item): ?>
                        <div class="riwayat-item">
                            <div class="riwayat-top">
                                <span class="riwayat-judul"><?php echo htmlspecialchars($item['judul']); ?></span>
                                <span class="badge-status <?php echo strtolower($item['status']); ?>"><?php echo $item['status']; ?></span>
                            </div>
                            <p class="riwayat-konten"><?php echo htmlspecialchars($item['konten']); ?></p>
                            <div class="riwayat-meta">
                                <span class="badge-lokasi"><?php echo htmlspecialchars($item['nama_lokasi']); ?></span>
                                <span class="riwayat-tanggal"><?php echo date('d M Y, H:i', strtotime($item['created_at'])); ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>
</body>
</html>
