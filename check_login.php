<?php
session_start();

$input_pass = $_POST['password'] ?? '';

// กำหนด password สำหรับแต่ละ role
$user_pass  = "user123";
$admin_pass = "kojzoo00";

// ตัดสิน role
if ($input_pass === $user_pass) {
    $_SESSION['login'] = true;
    $_SESSION['role']  = 'user';
    header("Location: index.php");
    exit;
} elseif ($input_pass === $admin_pass) {
    $_SESSION['login'] = true;
    $_SESSION['role']  = 'admin';
    header("Location: index.php");
    exit;
} else {
    echo "Password ผิด!";
    echo '<br><a href="form_login.php">ลองอีกครั้ง</a>';
}
