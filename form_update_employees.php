<?php
require 'connect_db.php';

// 1. รับ id จาก URL
$id = $_GET['id'] ?? '';

if (!$id) {
    die("no employee id");
}

// 2. ดึงข้อมูลพนักงานคนนี้
$sql = "SELECT * FROM employees WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows != 1) {
    die("employee not found");
}

$emp = $result->fetch_assoc();
?>
<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>update employee</title>
</head>
<body>

<h2>ແກ້ໄຂຂໍ້ມູນພະນັກງານ</h2>

<form action="save_update_employees.php" method="POST">

    <!-- ส่ง id ไปด้วย แต่ไม่ให้ user แก้ -->
    <input type="hidden" name="id" value="<?= $emp['id'] ?>">

    <label>ຊື່</label><br>
    <input type="text" name="first_name" value="<?= htmlspecialchars($emp['first_name']) ?>" required><br><br>

    <label>ນາມສະກຸນ</label><br>
    <input type="text" name="last_name" value="<?= htmlspecialchars($emp['last_name']) ?>" required><br><br>

    <label>ວັນເດືອນປີເກີດ</label><br>
    <input type="date" name="date_of_birth" value="<?= $emp['date_of_birth'] ?>" required><br><br>

    <label>ບ້ານ</label><br>
    <input type="text" name="village" value="<?= htmlspecialchars($emp['village']) ?>" required><br><br>

    <label>ເມືອງ</label><br>
    <input type="text" name="district" value="<?= htmlspecialchars($emp['district']) ?>" required><br><br>

    <label>ແຂວງ</label><br>
    <input type="text" name="province" value="<?= htmlspecialchars($emp['province']) ?>" required><br><br>

    <label>ເບີໂທ</label><br>
    <input type="text" name="tel" value="<?= htmlspecialchars($emp['tel']) ?>" required><br><br>

    <label>ຕຳແໜ່ງ</label><br>
    <input type="text" name="rank" value="<?= htmlspecialchars($emp['rank']) ?>" required><br><br>

    <button type="submit">ບັນທຶກການແກ້ໄຂ</button>
    <a href="form_show_employees.php">ຍົກເລີກ</a>

</form>

</body>
</html>
