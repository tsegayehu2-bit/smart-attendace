<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Smart Attendance Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Smart QR Attendance</a>
    <div class="d-flex">
      <span class="text-white me-3">
        Welcome, <?php echo $_SESSION['admin']; ?>
      </span>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>
  </div>
</nav>
<div class="container mt-5">
<h2 class="mb-4 text-center">Dashboard</h2>
<div class="row g-4">
<!-- Add Student -->
<div class="col-md-3">
<div class="card shadow">
<div class="card-body text-center">
<h5 class="card-title">Add Student</h5>
<p class="card-text">Register new student manually.</p>
<a href="add_student.php" class="btn btn-success w-100">
Add Student
</a>
 </div>
</div>
</div>
<!-- Import Students -->
<div class="col-md-3">
<div class="card shadow">
<div class="card-body text-center">
<h5 class="card-title">Import Students</h5>
<p class="card-text">Upload CSV file to add multiple students.</p>
<a href="import_students.php" class="btn btn-warning w-100">
Import Students
</a>
</div>
</div>
</div>
<!-- Scan QR -->
<div class="col-md-3">
<div class="card shadow">
<div class="card-body text-center">
<h5 class="card-title">Scan QR Code</h5>
<p class="card-text">Scan student QR to mark attendance.</p>
<a href="scan.php" class="btn btn-primary w-100">
Scan QR
</a>
</div>
</div>
</div>
<!-- View Attendance -->
<div class="col-md-3">
<div class="card shadow">
<div class="card-body text-center">
<h5 class="card-title">View Attendance</h5>
<p class="card-text">See attendance records.</p>
<a href="view_attendance.php" class="btn btn-info w-100">
View Records
</a>
</div>
</div>
</div>
</div>
</div>
</body>
</html>

