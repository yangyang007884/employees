<?php
// connect_db.php

$host = "localhost";
$user = "k";          // user ที่สร้างใน MySQL
$pass = "kojzoo00";   // รหัสของ k
$db   = "mydb";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("can not connect mydb: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

echo "connect ok<br>";