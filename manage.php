<?php
session_start();
require 'database/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$id_user = $_SESSION['user_id'];
$isAdmin = ($_SESSION['role'] ?? 'member') === 'admin';
$pesan   = '';

// =========================================================
// AKSI KHUSUS ADMIN: APPROVE / REJECT
// =========================================================
if ($isAdmin && isset($_GET['approve'])) {
    $id_lore = (int)$_GET['approve'];
    $pdo->prepare("UPDATE lores SET status = 'VERIFIED' WHERE id = ?")
        ->execute([$id_lore]);
    $pesan = "<div class='alert alert-success'>Lore berhasil diverifikasi!</div>";
}

if ($isAdmin && isset($_GET['reject'])) {
    $id_lore = (int)$_GET['reject'];
    $pdo->prepare("UPDATE lores SET status = 'PENDING' WHERE id = ?")
        ->execute([$id_lore]);
    $pesan = "<div class='alert alert-error'>Status lore dikembalikan ke PENDING.</div>";
}

// =========================================================
// AKSI HAPUS
// Member hanya bisa hapus miliknya, admin bisa hapus semua
// =========================================================
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    if ($isAdmin) {
        $stmt = $pdo->prepare("DELETE FROM lores WHERE id = ?");
        $stmt->execute([$id_hapus]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM lores WHERE id = ? AND id_user = ?");
        $stmt->execute([$id_hapus, $id_user]);
    }
    $pesan = "<div class='alert alert-success'>Catatan berhasil dihapus!</div>";
}

// =========================================================
// AKSI TAMBAH & EDIT
// =========================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action    = $_POST['action'];
    $judul     = trim($_POST['judul']);
    $konten    = trim($_POST['konten']);
    $id_lokasi = $_POST['id_lokasi'];

    if ($action == 'tambah') {
        $stmt = $pdo->prepare("INSERT INTO lores (id_lokasi, id_user, judul, konten) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$id_lokasi, $id_user, $judul, $konten])) {
            // Admin tidak dapat XP saat tambah manual
            if (!$isAdmin) {
                $pdo->prepare("UPDATE users SET xp = xp + 50 WHERE id = ?")->execute([$id_user]);
            }
            $pesan = "<div class='alert alert-success'>Lore baru berhasil ditambahkan!" . (!$isAdmin ? " (+50 XP)" : "") . "</div>";
        }
    } elseif ($action == 'edit') {
        $id_lore = (int)$_POST['id_lore'];
        if ($isAdmin) {
            // Admin bisa edit semua lore
            $stmt = $pdo->prepare("UPDATE lores SET judul = ?, konten = ?, id_lokasi = ? WHERE id = ?");
            $stmt->execute([$judul, $konten, $id_lokasi, $id_lore]);
        } else {
            // Member hanya bisa edit miliknya
            $stmt = $pdo->prepare("UPDATE lores SET judul = ?, konten = ?, id_lokasi = ? WHERE id = ? AND id_user = ?");
            $stmt->execute([$judul, $konten, $id_lokasi, $id_lore, $id_user]);
        }
        $pesan = "<div class='alert alert-success'>Lore berhasil diperbarui!</div>";
    }
}

// =========================================================
// BACA DATA
// Admin: semua lore dari semua user
// Member: hanya lore milik sendiri
// =========================================================
if ($isAdmin) {
    $stmt = $pdo->prepare("
        SELECT lores.*, locations.nama_lokasi, users.username AS nama_penulis
        FROM lores
        JOIN locations ON lores.id_lokasi = locations.id_lokasi
        JOIN users ON lores.id_user = users.id
        ORDER BY lores.created_at DESC
    ");
    $stmt->execute();
} else {
    $stmt = $pdo->prepare("
        SELECT lores.*, locations.nama_lokasi, users.username AS nama_penulis
        FROM lores
        JOIN locations ON lores.id_lokasi = locations.id_lokasi
        JOIN users ON lores.id_user = users.id
        WHERE lores.id_user = ?
        ORDER BY lores.created_at DESC
    ");
    $stmt->execute([$id_user]);
}
$lores = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Daftar lokasi untuk dropdown
$locations = $pdo->query("SELECT id_lokasi, nama_lokasi FROM locations")->fetchAll(PDO::FETCH_ASSOC);

// Statistik khusus admin
$stats = [];
if ($isAdmin) {
    $stats['total_lore']   = $pdo->query("SELECT COUNT(*) FROM lores")->fetchColumn();
    $stats['total_user']   = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'member'")->fetchColumn();
    $stats['pending']      = $pdo->query("SELECT COUNT(*) FROM lores WHERE status = 'PENDING'")->fetchColumn();
    $stats['verified']     = $pdo->query("SELECT COUNT(*) FROM lores WHERE status = 'VERIFIED'")->fetchColumn();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isAdmin ? 'Panel Admin' : 'Manajemen Konten'; ?> - Lore Atlas</title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body class="crud-body">
<?php include 'navbar.php'; ?>
<div class="crud-container">

    <header class="crud-header">
        <div>
            <?php if ($isAdmin): ?>
                <h1>&#9881; Panel Administrator</h1>
                <p>Kelola seluruh konten dan pengguna Fasilitas Anomali.</p>
            <?php else: ?>
                <h1>Manajemen Catatan Lore</h1>
                <p>Kelola data penemuan anomali Anda di sini.</p>
            <?php endif; ?>
        </div>
        <a href="loreatlas.php" class="btn-back">Kembali ke Peta</a>
    </header>

    <?php echo $pesan; ?>

    <!-- =============================================
         STATISTIK KHUSUS ADMIN
    ============================================= -->
    <?php if ($isAdmin): ?>
    <section class="admin-stats">
        <div class="stat-card">
            <span class="stat-number"><?php echo $stats['total_lore']; ?></span>
            <span class="stat-label">Total Lore</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $stats['total_user']; ?></span>
            <span class="stat-label">Total Member</span>
        </div>
        <div class="stat-card stat-pending">
            <span class="stat-number"><?php echo $stats['pending']; ?></span>
            <span class="stat-label">Menunggu Review</span>
        </div>
        <div class="stat-card stat-verified">
            <span class="stat-number"><?php echo $stats['verified']; ?></span>
            <span class="stat-label">Terverifikasi</span>
        </div>
    </section>
    <?php endif; ?>

    <!-- =============================================
         FORM TAMBAH LORE
    ============================================= -->
    <section class="crud-card">
        <h2><?php echo $isAdmin ? 'Tambah Catatan (sebagai Admin)' : 'Tambah Catatan Baru'; ?></h2>
        <form method="POST" class="crud-form">
            <input type="hidden" name="action" value="tambah">
            <div class="form-row">
                <div class="form-group-crud">
                    <label>Judul Teori</label>
                    <input type="text" name="judul" required placeholder="Masukkan judul...">
                </div>
                <div class="form-group-crud">
                    <label>Pilih Lokasi Anomali</label>
                    <select name="id_lokasi" required>
                        <option value="">-- Pilih Zona --</option>
                        <?php foreach ($locations as $loc): ?>
                            <option value="<?php echo $loc['id_lokasi']; ?>"><?php echo htmlspecialchars($loc['nama_lokasi']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group-crud">
                <label>Isi Catatan</label>
                <textarea name="konten" rows="3" required placeholder="Tuliskan detail anomali..."></textarea>
            </div>
            <button type="submit" class="btn-submit-crud">+ Simpan ke Database</button>
        </form>
    </section>

    <!-- =============================================
         TABEL DAFTAR LORE
    ============================================= -->
    <section class="crud-card">
        <h2><?php echo $isAdmin ? 'Semua Catatan Komunitas' : 'Daftar Catatan Anda'; ?></h2>
        <div class="table-responsive">
            <table class="crud-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <?php if ($isAdmin): ?><th>Penulis</th><?php endif; ?>
                        <th>Zona Lokasi</th>
                        <th>Judul Lore</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($lores) == 0): ?>
                        <tr><td colspan="<?php echo $isAdmin ? 6 : 5; ?>" style="text-align:center;padding:2rem;">Belum ada data.</td></tr>
                    <?php else: ?>
                        <?php foreach ($lores as $lore): ?>
                        <tr>
                            <td><?php echo date('d M Y', strtotime($lore['created_at'])); ?></td>
                            <?php if ($isAdmin): ?>
                            <td><span class="badge-user"><?php echo htmlspecialchars($lore['nama_penulis']); ?></span></td>
                            <?php endif; ?>
                            <td><span class="badge-lokasi"><?php echo htmlspecialchars($lore['nama_lokasi']); ?></span></td>
                            <td><strong><?php echo htmlspecialchars($lore['judul']); ?></strong></td>
                            <td><span class="badge-status <?php echo strtolower($lore['status']); ?>"><?php echo $lore['status']; ?></span></td>
                            <td>
                                <div class="action-buttons">
                                    <button onclick="bukaEdit(
                                        <?php echo $lore['id']; ?>,
                                        '<?php echo addslashes(htmlspecialchars($lore['judul'])); ?>',
                                        '<?php echo addslashes(htmlspecialchars($lore['konten'])); ?>',
                                        '<?php echo $lore['id_lokasi']; ?>'
                                    )" class="btn-action edit">Edit</button>

                                    <?php if ($isAdmin && $lore['status'] === 'PENDING'): ?>
                                        <a href="?approve=<?php echo $lore['id']; ?>" class="btn-action approve">&#10003; Verify</a>
                                    <?php elseif ($isAdmin && $lore['status'] === 'VERIFIED'): ?>
                                        <a href="?reject=<?php echo $lore['id']; ?>" onclick="return confirm('Kembalikan ke PENDING?')" class="btn-action reject">&#10007; Reject</a>
                                    <?php endif; ?>

                                    <a href="?hapus=<?php echo $lore['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')" class="btn-action delete">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</div>

<!-- Modal Edit -->
<div id="modalEdit" class="modal-backdrop hidden">
    <div class="modal-panel crud-modal">
        <h2>Edit Catatan</h2>
        <form method="POST" class="crud-form">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id_lore" id="edit_id">
            <div class="form-group-crud mt-3">
                <label>Judul Teori</label>
                <input type="text" name="judul" id="edit_judul" required>
            </div>
            <div class="form-group-crud mt-3">
                <label>Pilih Lokasi Anomali</label>
                <select name="id_lokasi" id="edit_lokasi" required>
                    <?php foreach ($locations as $loc): ?>
                        <option value="<?php echo $loc['id_lokasi']; ?>"><?php echo htmlspecialchars($loc['nama_lokasi']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group-crud mt-3">
                <label>Isi Catatan</label>
                <textarea name="konten" id="edit_konten" rows="4" required></textarea>
            </div>
            <div class="modal-actions mt-4">
                <button type="button" onclick="tutupEdit()" class="btn-cancel">Batal</button>
                <button type="submit" class="btn-send">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaEdit(id, judul, konten, id_lokasi) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_judul').value = judul;
        document.getElementById('edit_konten').value = konten;
        document.getElementById('edit_lokasi').value = id_lokasi;
        document.getElementById('modalEdit').classList.remove('hidden');
    }
    function tutupEdit() {
        document.getElementById('modalEdit').classList.add('hidden');
    }
</script>
</body>
</html>
