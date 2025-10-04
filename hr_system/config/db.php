<?php
// config/db.php - database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "hr_system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// use UTF-8
$conn->set_charset("utf8mb4");
?>