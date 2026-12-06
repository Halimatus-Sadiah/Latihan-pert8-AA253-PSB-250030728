<?php
session_start();
require 'auth.php';


wajibRole(['editor', 'admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Editor</title>
</head>
<body>
    <h1 style="color: blue;">Selamat Datang di Panel EDITOR.PHP</h1>
    <p>Halo <strong><?= htmlspecialchars($_SESSION['user']); ?></strong>, tingkat otorisasi Anda cocok untuk halaman ini.</p>
    <br>
    <a href="beranda.php">Kembali ke Beranda</a>
</body>
</html>