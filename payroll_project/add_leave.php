<?php
include 'db.php';

$sql = "INSERT INTO Leave_Record (emp_id, total_leaves)
VALUES ($_POST[emp_id], $_POST[leaves])";

echo $conn->query($sql) ? "Leave Added" : $conn->error;
?>