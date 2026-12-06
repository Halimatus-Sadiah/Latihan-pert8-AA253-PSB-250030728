<?php
session_start();
require 'auth.php';


wajibRole(['admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Admin</title>
</head>
<body>
    <h1 style="color: red;">Selamat Datang di Panel ADMIN.PHP</h1>
    <p>Halo Admin <strong><?= htmlspecialchars($_SESSION['user']); ?></strong>, Anda berhasil memverifikasi hak akses.</p>
    <br>
    <a href="beranda.php">Kembali ke Beranda</a>
</body>
</html>