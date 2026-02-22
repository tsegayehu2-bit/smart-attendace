<?php
include 'config.php';
//require_once __DIR__ . '/phpqrcode/qrlib.php';
//include 'phpqrcode/qrlib.php';

if(isset($_POST['add'])){
    $student_id = $_POST['student_id'];
    $fullname = $_POST['fullname'];
    $department = $_POST['department'];

    $qr_data = $student_id;
    $file = "qrcodes/".$student_id.".png";

    //QRcode::png($qr_data, $file);

    $sql = "INSERT INTO students(student_id, fullname, department, qr_code)
            VALUES('$student_id','$fullname','$department','$file')";
    $conn->query($sql);

    echo "<script>alert('Student Added Successfully');</script>";
}
?>




<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Add Student</h3>
<form method="POST">
<input type="text" name="student_id" class="form-control mb-2" placeholder="Student ID" required>
<input type="text" name="fullname" class="form-control mb-2" placeholder="Full Name" required>
<input type="text" name="department" class="form-control mb-2" placeholder="Department" required>
<button name="add" class="btn btn-success">Add Student</button>
</form>

</body>
</html>
