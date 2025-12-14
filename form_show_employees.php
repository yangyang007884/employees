<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['login'])) {
    header("Location: form_login.php");
    exit;
}
$role = $_SESSION['role'];

require 'connect_db.php';

// ดึงข้อมูลพนักงาน
$sql = "SELECT * FROM employees ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>System Employees</title>
</head>
<body>

<h2>ຟອມບັນທຶກພະນັກງານ</h2>

<form action="save_employees.php" method="POST">

    <label>ຊື່</label><br>
    <input type="text" name="first_name" required><br><br>

    <label>ນາມສະກຸນ</label><br>
    <input type="text" name="last_name" required><br><br>

    <label>ວັນເດືອນປີເກີດ</label><br>
    <input type="date" name="date_of_birth" required><br><br>

    <label>ບ້ານ</label><br>
    <input type="text" name="village" required><br><br>

    <label>ເມືອງ</label><br>
    <input type="text" name="district" required><br><br>

    <label>ແຂວງ</label><br>
    <input type="text" name="province" required><br><br>

    <label>ເບີໂທ</label><br>
    <input type="text" name="tel" required><br><br>

    <label>ຕຳແໜ່ງ (rank)</label><br>
    <input type="text" name="rank" required><br><br>

    <button type="submit">ບັນທຶກ</button>
</form>

<hr>

<h2>ຕາຕະລາງ ລາຍການພະນັກງານ</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>id</th>
        <th>ຊື່</th>
        <th>ນາມສະກຸນ</th>
        <th>ວັນເດືອນປີເກີດ</th>
        <th>ບ້ານ</th>
        <th>ເມືອງ</th>
        <th>ແຂວງ</th>
        <th>ເບີໂທ</th>
        <th>ຕຳແໜ່ງ</th>
        <?php if ($role === 'admin'): ?>
            <th>Update</th>
            <th>Delete</th>
        <?php endif; ?>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['first_name']) ?></td>
            <td><?= htmlspecialchars($row['last_name']) ?></td>
            <td><?= htmlspecialchars($row['date_of_birth']) ?></td>
            <td><?= htmlspecialchars($row['village']) ?></td>
            <td><?= htmlspecialchars($row['district']) ?></td>
            <td><?= htmlspecialchars($row['province']) ?></td>
            <td><?= htmlspecialchars($row['tel']) ?></td>
            <td><?= htmlspecialchars($row['rank']) ?></td>

            <?php if ($role === 'admin'): ?>
                <td>
                    <a href="form_update_employees.php?id=<?= $row['id'] ?>" onclick="return confirm('Update?')">Update</a>
                </td>
                <td>
                    <a href="delete_employees.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
                </td>
            <?php endif; ?>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
