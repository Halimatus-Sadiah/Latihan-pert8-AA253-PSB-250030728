<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "latihanpert8_db"; // Sesuai dengan nama database di phpMyAdmin Anda

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>