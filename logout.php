<?php
session_start();
session_destroy(); // Hapus memori user
header("Location: index.php"); // Lempar ke halaman login
exit;
?>