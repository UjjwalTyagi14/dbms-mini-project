<?php
include 'db.php';

$emp_id = $_POST['emp_id'];
$start = $_POST['start'];
$end = $_POST['end'];

// Convert empty values to NULL
$start = ($start == '') ? NULL : $start;
$end = ($end == '') ? NULL : $end;

// Use prepared statement (BEST PRACTICE)
$stmt = $conn->prepare("INSERT INTO Salary (emp_id, start_date, end_date) VALUES (?, ?, ?)");

$stmt->bind_param("iss", $emp_id, $start, $end);

if ($stmt->execute()) {
    echo "Salary Period Added";
} else {
    echo $stmt->error;
}
?>