<?php
$conn = new mysqli("127.0.0.1", "root", "1409", "payroll_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>