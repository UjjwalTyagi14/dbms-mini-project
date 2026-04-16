<?php
include 'db.php';

$sql = "INSERT INTO Employee (name, department, designation, date_of_joining)
VALUES ('$_POST[name]', '$_POST[department]', '$_POST[designation]', '$_POST[doj]')";

echo $conn->query($sql) ? "Employee Added" : $conn->error;
?>