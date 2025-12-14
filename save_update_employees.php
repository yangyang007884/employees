<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    die("คุณไม่มีสิทธิ์ลบข้อมูล!");
}
require 'connect_db.php';

// 1. รับค่าจาก form
$id            = $_POST['id'] ?? '';
$first_name    = $_POST['first_name'] ?? '';
$last_name     = $_POST['last_name'] ?? '';
$date_of_birth = $_POST['date_of_birth'] ?? '';
$village       = $_POST['village'] ?? '';
$district      = $_POST['district'] ?? '';
$province      = $_POST['province'] ?? '';
$tel           = $_POST['tel'] ?? '';
$rank          = $_POST['rank'] ?? '';

// 2. ตรวจว่ามี id ไหม
if (!$id) {
    die("no employee id");
}

// 3. สร้าง SQL update
$sql = "
    UPDATE employees SET
        first_name    = '$first_name',
        last_name     = '$last_name',
        date_of_birth = '$date_of_birth',
        village       = '$village',
        district      = '$district',
        province      = '$province',
        tel           = '$tel',
        `rank`        = '$rank'
    WHERE id = $id
";

// 4. รัน query
if ($conn->query($sql)) {
    echo "update finish<br>";
} else {
    echo "error: " . $conn->error . "<br>";
}

// 5. กลับหน้าหลัก
echo '<a href="form_show_employees.php">return employee list</a>';
