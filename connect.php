<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "it-exam";

$con = mysqli_connect($host, $user, $pass, $db_name);

if (!$con) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . mysqli_connect_error());
}

mysqli_set_charset($con, "utf8mb4");
?>