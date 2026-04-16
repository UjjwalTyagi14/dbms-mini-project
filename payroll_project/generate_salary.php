<?php
include 'db.php';

// Get employee ID
$emp_id = $_POST['emp_id'];

// 🔹 Main Query
$query = "SELECT 
e.name,
e.department,
e.designation,
p.basic_pay,
l.total_leaves
FROM Employee e
LEFT JOIN PayScale p 
ON e.department = p.department AND e.designation = p.designation
LEFT JOIN Leave_Record l 
ON e.emp_id = l.emp_id
WHERE e.emp_id = $emp_id";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) == 0) {
    die("No Data Found");
}

$row = mysqli_fetch_assoc($result);

// 🔹 Allowance
$allowance_query = "SELECT * FROM Allowance WHERE emp_id = $emp_id";
$allowance_result = mysqli_query($conn, $allowance_query);
$allowance = mysqli_fetch_assoc($allowance_result);

$total_allowance = 0;
if ($allowance) {
    $total_allowance = $allowance['da'] + $allowance['hra'] + $allowance['medical'] + $allowance['arrears'];
}

// 🔹 Deduction
$deduction_query = "SELECT * FROM Deduction WHERE emp_id = $emp_id";
$deduction_result = mysqli_query($conn, $deduction_query);
$deduction = mysqli_fetch_assoc($deduction_result);

$total_deduction = 0;
if ($deduction) {
    $total_deduction = $deduction['hostel'] + $deduction['bus'] + $deduction['security'] + $deduction['welfare'] + $deduction['other'];
}

// 🔹 Leave Deduction Logic
$leaves = $row['total_leaves'] ?? 0;
$per_day_salary = $row['basic_pay'] / 30;
$leave_cut = $leaves * $per_day_salary;

// 🔹 Final Salary
$final_salary = $row['basic_pay'] + $total_allowance - $total_deduction - $leave_cut;
?>

<!DOCTYPE html>
<html>
<head>
<title>Salary Slip</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f9;
}

.container {
    width: 500px;
    margin: 50px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0px 4px 12px rgba(0,0,0,0.2);
}

h2 {
    text-align: center;
    color: #2c3e50;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #3498db;
    color: white;
    padding: 10px;
    text-align: left;
    width: 50%;
}

td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

.final {
    color: green;
    font-weight: bold;
    font-size: 18px;
}

button {
    margin-top: 15px;
    width: 100%;
    padding: 10px;
    background: #2ecc71;
    border: none;
    color: white;
    cursor: pointer;
}

button:hover {
    background: #27ae60;
}
</style>

</head>

<body>

<div class="container">
    <h2>Salary Slip</h2>

    <table>
        <tr><th>Name</th><td><?= $row['name'] ?></td></tr>
        <tr><th>Department</th><td><?= $row['department'] ?></td></tr>
        <tr><th>Designation</th><td><?= $row['designation'] ?></td></tr>
        <tr><th>Basic Pay</th><td><?= $row['basic_pay'] ?></td></tr>
        <tr><th>Allowance</th><td><?= $total_allowance ?></td></tr>
        <tr><th>Deduction</th><td><?= $total_deduction ?></td></tr>
        <tr><th>Leaves</th><td><?= $leaves ?></td></tr>
        <tr><th>Leave Cut</th><td><?= round($leave_cut,2) ?></td></tr>
        <tr class="final"><th>Final Salary</th><td><?= round($final_salary,2) ?></td></tr>
    </table>

    <a href="index.html">
        <button>Go Back</button>
    </a>
</div>

</body>
</html>