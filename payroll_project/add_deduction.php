<?php
include 'db.php';

$sql = "INSERT INTO Deduction (emp_id, hostel, bus, security, welfare, other)
VALUES ($_POST[emp_id], $_POST[hostel], $_POST[bus], $_POST[security], $_POST[welfare], $_POST[other])";

echo $conn->query($sql) ? "Deduction Added" : $conn->error;
?>