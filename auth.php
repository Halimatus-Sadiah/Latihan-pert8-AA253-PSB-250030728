<?php

function wajibLogin() {
    if (empty($_SESSION['login'])) {
        header("Location: login.php");
        exit();
    }
}

// Fungsi mengecek kecocokan role user dengan hak akses halaman (Slide 27)
function wajibRole(array $boleh) {
    wajibLogin();
    if (!in_array($_SESSION['role'], $boleh, true)) {
        http_response_code(403);
        exit("403 - Akses ditolak");
    }
}
?>