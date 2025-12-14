<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    die("คุณไม่มีสิทธิ์ลบข้อมูล!");
}
require 'connect_db.php';

$id = $_GET['id'] ?? '';
if ($id) {
    $sql = "DELETE FROM employees WHERE id = $id";
    if ($conn->query($sql)) {
        echo "Delete successful<br>";
    } else {
        echo "Error deleting: " . $conn->error . "<br>";
    }
} else {
    echo "No ID specified<br>";
}
echo '<a href="form_show_employees.php">Return to employee list</a>';

