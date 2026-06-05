<?php
// navbar.php - Include di semua halaman non-peta
// Pastikan session sudah di-start sebelum include ini
$currentPage = basename($_SERVER['PHP_SELF']);
$isAdmin = ($_SESSION['role'] ?? 'member') === 'admin';
?>
<nav class="top-navbar">
    <a href="loreatlas.php" class="navbar-brand">LORE ATLAS</a>

    <div class="navbar-links">
        <a href="loreatlas.php" class="navbar-link <?php echo $currentPage==='loreatlas.php'?'active':''; ?>">
            <svg viewBox="0 0 24 24"><path d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Map Explorer
        </a>
        <a href="manage.php" class="navbar-link <?php echo $currentPage==='manage.php'?'active':''; ?>">
            <svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            <?php echo $isAdmin ? 'Panel Admin' : 'Manajemen'; ?>
        </a>
        <a href="profile.php" class="navbar-link <?php echo $currentPage==='profile.php'?'active':''; ?>">
            <svg viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            Profil
        </a>
        <a href="leaderboard.php" class="navbar-link <?php echo $currentPage==='leaderboard.php'?'active':''; ?>">
            <svg viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            Leaderboard
        </a>

    </div>

    <div class="navbar-user">
        <div class="navbar-avatar <?php echo $isAdmin ? 'avatar-admin' : ''; ?>">
            <?php echo strtoupper(substr($_SESSION['username'], 0, 2)); ?>
        </div>
        <div class="navbar-user-info">
            <span class="navbar-username">
                <?php echo htmlspecialchars($_SESSION['username']); ?>
                <?php if ($isAdmin): ?><span class="role-badge-admin">ADMIN</span><?php endif; ?>
            </span>
            <span class="navbar-xp">
                <?php
                // Ambil XP dari session jika ada, atau query ulang
                if (!isset($currentXP)) {
                    require_once 'database/db_connect.php';
                    $s = $pdo->prepare("SELECT xp FROM users WHERE id = ?");
                    $s->execute([$_SESSION['user_id']]);
                    $currentXP = $s->fetchColumn() ?? 0;
                }
                $lvl = floor($currentXP / 100) + 1;
                ?>
                Lv.<?php echo $lvl; ?> &bull; <?php echo $currentXP; ?> XP
            </span>
        </div>
        <a href="logout.php" class="navbar-logout" title="Disconnect">
            <svg viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
        </a>
    </div>
</nav>
