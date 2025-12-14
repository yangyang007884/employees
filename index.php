<?php
session_start();

// ยังไม่ login → ส่งไป form_login.php
if (!isset($_SESSION['login'])) {
    header("Location: form_login.php");
    exit;
}

// login แล้ว → เช็ค role
$role = $_SESSION['role'];
?>
<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>Index</title>
</head>
<body>

<h1>Welcome to Employee System</h1>

<p>คุณเข้าสู่ระบบในฐานะ: <strong><?= $role ?></strong></p>

<ul>
    <li><a href="form_show_employees.php">จัดการพนักงาน</a></li>
    <?php if ($role === 'admin'): ?>
        <li><a href="admin_panel.php">Admin Panel</a></li>
    <?php endif; ?>
</ul>

<a href="logout.php">Logout</a>

</body>
</html>
