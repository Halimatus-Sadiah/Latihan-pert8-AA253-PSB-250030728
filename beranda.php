<?php
session_start();
require 'auth.php';


wajibRole(['admin', 'editor', 'viewer']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda</title>
</head>
<body>
    <h2>Halaman Beranda</h2>
    <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['user']); ?></strong>!</p>
    <p>Role Anda saat ini: <strong><?= $_SESSION['role']; ?></strong></p>
    <hr>

    <h3>Menu Navigasi Halaman Sesuai Hak Akses:</h3>
    <ul>
        <li><a href="admin.php">Akses Halaman admin.php</a> (Hanya Admin)</li>
        <li><a href="editor.php">Akses Halaman editor.php</a> (Admin & Editor)</li>
    </ul>

    <br>
    <a href="logout.php" style="color: red;">Logout</a>
</body>
</html>