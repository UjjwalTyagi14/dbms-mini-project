<?php
include 'db.php';

$sql = "INSERT INTO Allowance (emp_id, da, hra, medical, arrears)
VALUES ($_POST[emp_id], $_POST[da], $_POST[hra], $_POST[medical], $_POST[arrears])";

echo $conn->query($sql) ? "Allowance Added" : $conn->error;
?>