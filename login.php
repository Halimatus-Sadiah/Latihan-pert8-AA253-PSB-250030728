<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Berbasis Role</title>
</head>
<body>

    <h3>Sistem Pembatasan Akses Berbasis Role</h3>

   
    <?php if (isset($_SESSION['flash'])) : ?>
        <div style="color: white; background-color: red; padding: 10px; margin-bottom: 10px; width: 300px;">
            <?php 
                echo $_SESSION['flash']; 
                unset($_SESSION['flash']); // Langsung dihapus setelah ditampilkan
            ?>
        </div>
    <?php endif; ?>

    
    <form action="proses_login.php" method="post">
        <input type="text" name="username" placeholder="Username" required autocomplete="off"><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>

</body>
</html>