<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tim Ekspedisi - Lore Atlas</title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body class="team-body">
<?php include 'navbar.php'; ?>
    <div class="team-container">
        <header class="team-header">
            <h1>Otorisasi Akses: Profil Peneliti</h1>
            <p>Mengenal lebih dekat tim pengembang di balik berdirinya Fasilitas Anomali Lore Atlas.</p>
        </header>

        <div class="team-grid">

            <div class="team-card">
                <div class="team-photo-wrap samuel-border">
                    <?php if (file_exists('assets/img/samuel.jpg') || file_exists('assets/img/samuel.png') || file_exists('assets/img/samuel.jpeg')): ?>
                        <img src="assets/img/samuel.<?php echo file_exists('assets/img/samuel.jpeg') ? 'jpeg' : (file_exists('assets/img/samuel.jpg') ? 'jpg' : 'png'); ?>"
                             alt="Samuel Rudolf" class="team-photo">
                    <?php else: ?>
                        <div class="avatar-large samuel">SR</div>
                    <?php endif; ?>
                </div>
                <h3>Samuel Rudolf</h3>
                <p class="role">Project Chairman</p>
                <p class="desc">Mengoordinasikan keseluruhan manajemen proyek, memastikan setiap komponen fasilitas berjalan sesuai standar prosedur dan target operasional.</p>
            </div>

            <div class="team-card">
                <div class="team-photo-wrap justin-border">
                    <?php if (file_exists('assets/img/justin.jpg') || file_exists('assets/img/justin.png') || file_exists('assets/img/justin.jpeg')): ?>
                        <img src="assets/img/justin.<?php echo file_exists('assets/img/justin.jpeg') ? 'jpeg' : (file_exists('assets/img/justin.jpg') ? 'jpg' : 'png'); ?>"
                             alt="Justin Aldefa" class="team-photo">
                    <?php else: ?>
                        <div class="avatar-large justin">JL</div>
                    <?php endif; ?>
                </div>
                <h3>Justin Aldefa Lengkong Wenur</h3>
                <p class="role">Lead Developer</p>
                <p class="desc">Informatics Student (UNSRAT). Berfokus pada perancangan arsitektur sistem, integrasi teknologi AI, serta pengembangan alur logika utama fasilitas anomali.</p>
            </div>

            <div class="team-card">
                <div class="team-photo-wrap manuel-border">
                    <?php if (file_exists('assets/img/manuel.jpg') || file_exists('assets/img/manuel.png') || file_exists('assets/img/manuel.jpeg')): ?>
                        <img src="assets/img/manuel.<?php echo file_exists('assets/img/manuel.jpeg') ? 'jpeg' : (file_exists('assets/img/manuel.jpg') ? 'jpg' : 'png'); ?>"
                             alt="Manuel Lasut" class="team-photo">
                    <?php else: ?>
                        <div class="avatar-large manuel">ML</div>
                    <?php endif; ?>
                </div>
                <h3>Manuel Lasut</h3>
                <p class="role">System Tester</p>
                <p class="desc">Bertanggung jawab atas pengujian stabilitas (Quality Assurance) dan pencarian celah anomali atau bug di dalam sistem interaktif.</p>
            </div>

        </div>
    </div>
</body>
</html>
