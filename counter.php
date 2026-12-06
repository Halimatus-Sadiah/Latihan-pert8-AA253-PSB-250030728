<?php
session_start();


if (isset($_POST['reset'])) {
    unset($_SESSION['kunjungan']);
    header("Location: counter.php");
    exit();
}


if (!isset($_SESSION['kunjungan'])) {
    $_SESSION['kunjungan'] = 0;
} else {
    $_SESSION['kunjungan']++;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Counter Kunjungan</title>
</head>
<body>
<p>Anda mengunjungi halaman ini <?php echo $_SESSION['kunjungan']; ?> kali.</p>

<form method="post">
    <button type="submit" name="reset">Reset</button>
</form>
