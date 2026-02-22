<?php
include 'config.php';
$result = $conn->query("SELECT * FROM attendance");
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance List</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Attendance Records</h3>

<table class="table table-bordered">
<tr>
<th>Student ID</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['student_id']; ?></td>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['time']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
