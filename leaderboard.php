<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require 'database/db_connect.php';

$id_user = $_SESSION['user_id'];
$isAdmin = ($_SESSION['role'] ?? 'member') === 'admin';

// Ambil semua member diurutkan berdasarkan XP
$stmt = $pdo->query("
    SELECT 
        users.id,
        users.username,
        users.xp,
        users.role,
        COUNT(lores.id) AS total_lore,
        SUM(CASE WHEN lores.status = 'VERIFIED' THEN 1 ELSE 0 END) AS total_verified
    FROM users
    LEFT JOIN lores ON users.id = lores.id_user
    WHERE users.role = 'member'
    GROUP BY users.id
    ORDER BY users.xp DESC, total_verified DESC
");
$leaderboard = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Cari posisi user yang sedang login
$myRank = 0;
foreach ($leaderboard as $i => $row) {
    if ($row['id'] == $id_user) {
        $myRank = $i + 1;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - Lore Atlas</title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body class="profile-body">
<?php include 'navbar.php'; ?>
<div class="profile-container">

    <header class="crud-header">
        <div>
            <h1>&#127942; Papan Peringkat Explorer</h1>
            <p>Daftar Explorer terbaik Fasilitas Anomali berdasarkan XP dan kontribusi lore.</p>
        </div>
        <a href="loreatlas.php" class="btn-back">Kembali ke Peta</a>
    </header>

    <!-- Info Peringkat User Sendiri -->
    <?php if (!$isAdmin && $myRank > 0): ?>
    <div class="my-rank-banner">
        <span class="my-rank-label">Peringkat Anda Saat Ini</span>
        <span class="my-rank-num">#<?php echo $myRank; ?></span>
        <span class="my-rank-label">dari <?php echo count($leaderboard); ?> Explorer</span>
    </div>
    <?php endif; ?>

    <div class="crud-card">
        <div class="table-responsive">
            <table class="crud-table leaderboard-table">
                <thead>
                    <tr>
                        <th style="width:60px; text-align:center;">Rank</th>
                        <th>Explorer</th>
                        <th style="text-align:center;">Level</th>
                        <th style="text-align:center;">Total XP</th>
                        <th style="text-align:center;">Total Lore</th>
                        <th style="text-align:center;">Terverifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($leaderboard) === 0): ?>
                        <tr><td colspan="6" style="text-align:center;padding:2rem;">Belum ada data explorer.</td></tr>
                    <?php else: ?>
                        <?php foreach ($leaderboard as $i => $row):
                            $rank       = $i + 1;
                            $level      = floor($row['xp'] / 100) + 1;
                            $isMe       = ($row['id'] == $id_user);
                            $rankClass  = $rank === 1 ? 'rank-gold' : ($rank === 2 ? 'rank-silver' : ($rank === 3 ? 'rank-bronze' : ''));
                            $rowClass   = $isMe ? 'leaderboard-me' : '';
                            $medal      = $rank === 1 ? '&#127947;' : ($rank === 2 ? '&#129352;' : ($rank === 3 ? '&#129353;' : $rank));
                        ?>
                        <tr class="<?php echo $rowClass; ?>">
                            <td style="text-align:center;">
                                <span class="rank-badge <?php echo $rankClass; ?>"><?php echo $medal; ?></span>
                            </td>
                            <td>
                                <div class="lb-user">
                                    <div class="lb-avatar <?php echo $isMe ? 'lb-avatar-me' : ''; ?>">
                                        <?php echo strtoupper(substr($row['username'], 0, 2)); ?>
                                    </div>
                                    <span class="lb-username">
                                        <?php echo htmlspecialchars($row['username']); ?>
                                        <?php if ($isMe): ?>
                                            <span class="lb-you-badge">YOU</span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </td>
                            <td style="text-align:center;">
                                <span class="lb-level">Lv. <?php echo $level; ?></span>
                            </td>
                            <td style="text-align:center;">
                                <span class="lb-xp"><?php echo number_format($row['xp']); ?> XP</span>
                            </td>
                            <td style="text-align:center; color:#94a3b8;"><?php echo $row['total_lore']; ?></td>
                            <td style="text-align:center;">
                                <span style="color:#34d399; font-weight:600;"><?php echo $row['total_verified'] ?? 0; ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
