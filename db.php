<?php
$host = "localhost";
$user = "root";      // عدّل إذا عندك يوزر مختلف
$pass = "farah21102005";
$db   = "job_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

mysqli_set_charset($conn, "utf8mb4");
session_start();
?>
