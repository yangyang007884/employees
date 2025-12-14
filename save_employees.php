<?php
require 'connect_db.php';

$first_name    = $_POST['first_name'] ?? '';
$last_name     = $_POST['last_name'] ?? '';
$date_of_birth = $_POST['date_of_birth'] ?? '';
$village       = $_POST['village'] ?? '';
$district      = $_POST['district'] ?? '';
$province      = $_POST['province'] ?? '';
$tel           = $_POST['tel'] ?? '';
$rank          = $_POST['rank'] ?? '';

// ใส่ `rank` ด้วย backtick กันชน keyword
$sql = "
    INSERT INTO employees
        (first_name, last_name, date_of_birth, village, district, province, tel, `rank`)
    VALUES
        ('$first_name', '$last_name', '$date_of_birth', '$village', '$district', '$province', '$tel', '$rank')
";

if ($conn->query($sql)) {
    echo "submit finish<br>";
} else {
    echo "error: " . $conn->error . "<br>";
}

echo '<a href="form_show_employees.php">return form</a>';