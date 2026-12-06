<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $user_data = mysqli_fetch_assoc($result);
        
        
        session_regenerate_id(true); 

        
        $_SESSION['login'] = true;
        $_SESSION['user']  = $user_data['username'];
        $_SESSION['role']  = $user_data['role']; 

       
        header("Location: beranda.php");
        exit();
    } else {
        
        $_SESSION['flash'] = "Kombinasi Username atau Password Salah!";
        header("Location: login.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>