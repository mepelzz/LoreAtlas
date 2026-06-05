<?php
session_start();
require 'database/db_connect.php';

// Jika user sudah login, arahkan langsung ke peta
if (isset($_SESSION['user_id'])) {
    header("Location: loreatlas.php");
    exit;
}

$pesan_error = '';
$pesan_sukses = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action   = $_POST['action'];
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($action == 'register') {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $pesan_error = "Username sudah digunakan oleh Explorer lain!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            // Role default saat register selalu 'member'
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role, xp) VALUES (?, ?, 'member', 0)");
            if ($stmt->execute([$username, $hashed_password])) {
                $pesan_sukses = "Registrasi berhasil! Silakan Login.";
            } else {
                $pesan_error = "Terjadi kesalahan pada sistem.";
            }
        }
    } elseif ($action == 'login') {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            // FIX: Simpan role di session agar bisa dicek di semua halaman
            $_SESSION['role']     = $user['role'];
            header("Location: loreatlas.php");
            exit;
        } else {
            $pesan_error = "Otorisasi Gagal: Username atau Password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lore Atlas - Access Terminal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="gradient-bar"></div>
        
        <div class="text-center mb-8">
            <h1 class="title">LORE ATLAS</h1>
            <p class="subtitle">FASILITAS RISET ANOMALI</p>
        </div>

        <?php if ($pesan_error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($pesan_error); ?></div>
        <?php endif; ?>
        <?php if ($pesan_sukses): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($pesan_sukses); ?></div>
        <?php endif; ?>

        <form id="form-login" method="POST">
            <input type="hidden" name="action" value="login">
            <div class="form-group">
                <label>USERNAME</label>
                <input type="text" name="username" required autocomplete="off">
            </div>
            <div class="form-group">
                <label>PASSWORD</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-blue">KONEK KE JARINGAN</button>
            <p class="link-text">Belum punya akses? <button type="button" onclick="toggleForm()" class="link-btn">Daftar Explorer Baru</button></p>
        </form>

        <form id="form-register" method="POST" class="hidden">
            <input type="hidden" name="action" value="register">
            <div class="form-group">
                <label>PILIH USERNAME</label>
                <input type="text" name="username" required autocomplete="off">
            </div>
            <div class="form-group">
                <label>BUAT PASSWORD</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-cyan">BUAT OTORISASI BARU</button>
            <p class="link-text">Sudah punya akses? <button type="button" onclick="toggleForm()" class="link-btn">Kembali Login</button></p>
        </form>
    </div>

    <script>
        function toggleForm() {
            document.getElementById('form-login').classList.toggle('hidden');
            document.getElementById('form-register').classList.toggle('hidden');
        }
    </script>
</body>
</html>
