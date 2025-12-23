<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "run_event";

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ");
}
?>