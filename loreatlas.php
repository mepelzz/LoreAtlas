<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require 'database/db_connect.php';

// 1. Ambil daftar lokasi yang sudah dibeli user
$unlocked_by_user = [];
$stmtUnlock = $pdo->prepare("SELECT id_lokasi FROM user_unlocked_locations WHERE id_user = ?");
$stmtUnlock->execute([$_SESSION['user_id']]);
$unlocked_by_user = $stmtUnlock->fetchAll(PDO::FETCH_COLUMN);

// 2. Ambil data Profile (XP dan Role) dari tabel users
$stmtUser = $pdo->prepare("SELECT xp, role FROM users WHERE id = ?");
$stmtUser->execute([$_SESSION['user_id']]);
$userData = $stmtUser->fetch();

$currentXP    = $userData['xp'] ?? 0;
$currentLevel = floor($currentXP / 100) + 1;

// Sinkronisasi role di session
$_SESSION['role'] = $userData['role'] ?? 'member';
$isAdmin = ($_SESSION['role'] === 'admin');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lore Atlas - Map Explorer</title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body class="map-layout">

    <aside class="sidebar-left glass-panel">
        <div class="sidebar-content">
            <h1 class="brand-title">LORE ATLAS</h1>
            
            <div class="profile-card">
                <div class="profile-header">
                    <div class="avatar <?php echo $isAdmin ? 'avatar-admin' : ''; ?>">
                        <?php echo strtoupper(substr($_SESSION['username'], 0, 2)); ?>
                    </div>
                    <div class="user-info">
                        <p class="username">
                            <?php echo htmlspecialchars($_SESSION['username']); ?>
                            <?php if ($isAdmin): ?>
                                <span class="role-badge-admin">ADMIN</span>
                            <?php endif; ?>
                        </p>
                        <p class="xp-text">
                            Level <span id="current-level"><?php echo $currentLevel; ?></span>
                            &bull; <span id="current-xp"><?php echo $currentXP; ?></span> XP
                        </p>
                    </div>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-bar-fill"></div>
                </div>
                <div class="badges">
                    <?php if ($isAdmin): ?>
                        <span class="badge badge-admin">&#9881; Administrator</span>
                        <span class="badge">Lorekeeper</span>
                    <?php else: ?>
                        <span class="badge">Pathfinder</span>
                        <span class="badge">Lorekeeper</span>
                    <?php endif; ?>
                </div>
            </div>

            <nav class="nav-menu">
                <a href="loreatlas.php" class="nav-link active">
                    <svg viewBox="0 0 24 24"><path d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Map Explorer
                </a>
                <a href="manage.php" class="nav-link">
                    <svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    <?php echo $isAdmin ? 'Panel Admin' : 'Manajemen Konten'; ?>
                </a>
                <a href="profile.php" class="nav-link">
                    <svg viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Profil Saya
                </a>
                <a href="leaderboard.php" class="nav-link">
                    <svg viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Leaderboard
                </a>
                <a href="logout.php" class="nav-link danger mt-auto">
                    <svg viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Disconnect
                </a>
            </nav>

            <!-- Footer Tim Peneliti -->
            <a href="team.php" class="sidebar-team-footer">
                <div class="sidebar-team-avatars">
                    <div class="team-mini-avatar" style="background:linear-gradient(135deg,#1e3a8a,#0369a1);">JL</div>
                    <div class="team-mini-avatar" style="background:linear-gradient(135deg,#4c1d95,#7e22ce);">SR</div>
                    <div class="team-mini-avatar" style="background:linear-gradient(135deg,#92400e,#b91c1c);">ML</div>
                </div>
                <div class="sidebar-team-info">
                    <span class="sidebar-team-label">TIM PENELITI</span>
                    <span class="sidebar-team-sub">Lihat profil anggota →</span>
                </div>
            </a>
        </div>
    </aside>

    <main class="main-map">
        <header class="map-header">
            <div>
                <h2 class="map-title" id="map-realm-title">Peta Dunia Sihir</h2>
                <div class="map-era glass-box mt-2" style="display:inline-block;">
                    ERA KETIGA &#10022; <span id="map-era-text">Abad Sihir Modern</span>
                </div>
            </div>
            <div class="map-selector">
                <select id="mapSelect" onchange="switchMap(this.value)" class="map-select-fantasy"
                    data-titles='{"harry_potter_interactive_map.svg":"Peta Dunia Sihir","hogwarts_map_pure_svg.svg":"Kastil Hogwarts","narnia_map_svg.svg":"Peta Dunia Narnia","adventure_time_map_svg.svg":"Land of Ooo","gravity_falls_map_svg.svg":"Peta Gravity Falls"}'
                    data-eras='{"harry_potter_interactive_map.svg":"Abad Sihir Modern","hogwarts_map_pure_svg.svg":"Sekolah Sihir Tertua","narnia_map_svg.svg":"Era Sang Singa & Sang Penyihir","adventure_time_map_svg.svg":"Pasca Mushroom War","gravity_falls_map_svg.svg":"Musim Panas Penuh Misteri"}'>
                    <option value="harry_potter_interactive_map.svg">Dunia Sihir (Harry Potter)</option>
                    <option value="hogwarts_map_pure_svg.svg">Kastil Hogwarts</option>
                    <option value="narnia_map_svg.svg">Dunia Narnia</option>
                    <option value="adventure_time_map_svg.svg">Land of Ooo (Adventure Time)</option>
                    <option value="gravity_falls_map_svg.svg">Gravity Falls</option>
                </select>
            </div>
        </header>

        <div id="map-container">
            <p class="loading-text animate-pulse">MEMUAT PETA DUNIA...</p>
        </div>
    </main>

    <aside class="sidebar-right">
        <div class="decorative-header"></div>
        <div class="lore-content-area">
            <div class="location-header">
                <h3 id="location-title">Menunggu Input...</h3>
                <span class="location-tag">Location</span>
            </div>
            <p id="location-desc">Silakan klik area mana saja di peta untuk melihat detail lore-nya.</p>
            <div id="unlock-container" class="hidden">
                <button id="btn-unlock-area" class="btn-unlock">
                    <svg class="animate-pulse" viewBox="0 0 24 24"><path d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                    BUKA AKSES ZONA (<span id="unlock-cost"><?php echo $location['unlock_cost'] ?? 0; ?></span> XP)
                </button>
            </div>
            <div id="loreList"></div>
        </div>
        <div class="sidebar-footer">
            <button onclick="openLoreModal()" class="btn-submit-lore">+ Submit Lore</button>
        </div>
    </aside>

    <div id="loreModal" class="modal-backdrop hidden">
        <div class="modal-overlay" onclick="closeLoreModal()"></div>
        <div id="loreModalPanel" class="modal-panel">
            <div class="modal-header">
                <div class="modal-title-box">
                    <span class="modal-icon"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg></span>
                    <h2>Submit Lore Baru</h2>
                </div>
                <button onclick="closeLoreModal()" class="btn-close-modal"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
            </div>
            <form id="loreForm" onsubmit="handleLoreSubmit(event)">
                <div class="form-group-modal">
                    <h1>Judul Teori</h1>
                    <input id="loreTitle" type="text" required placeholder="cth. Asal-usul Sektor Nol...">
                </div>
                <div class="form-group-modal">
                    <h1>ISI CATATAN</h1>
                    <textarea id="loreContent" required rows="4" placeholder="Tuliskan temuan, teori, atau catatan lapangan Anda di sini..."></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" onclick="closeLoreModal()" class="btn-cancel">Batal</button>
                    <button type="submit" class="btn-send">Kirim Catatan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Kirim data role dari PHP ke JavaScript secara aman -->
    <script>
        const CURRENT_USER_ROLE = '<?php echo $_SESSION['role'] ?? 'member'; ?>';
        const userPurchasedAreas = <?php echo json_encode($unlocked_by_user); ?>;
    </script>
    <script src="js/data-handler.js?v=<?php echo time(); ?>"></script>
    <script src="js/map-engine.js?v=<?php echo time(); ?>"></script>
    <script src="js/main.js?v=<?php echo time(); ?>"></script>
    <script>
        <?php echo "const userPurchasedAreas = " . json_encode($unlocked_by_user) . ";"; ?>
    </script>
</body>
</html>
