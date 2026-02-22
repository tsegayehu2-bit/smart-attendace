<?php
include 'config.php';

if (!isset($_GET['student_id']) || empty($_GET['student_id'])) {
    header("Location: scan.php");
    exit();
}

$student_id = $_GET['student_id'];
$date = date("Y-m-d");
$time = date("H:i:s");

// Check student exists
$student_check = $conn->query("SELECT * FROM students WHERE student_id='$student_id'");

if ($student_check->num_rows == 0) {
    echo "<h3 style='color:red;'>Invalid Student QR Code!</h3>";
    echo "<a href='scan.php'>Go Back</a>";
    exit();
}

// Check duplicate
$check = $conn->query("SELECT * FROM attendance 
                       WHERE student_id='$student_id' 
                       AND date='$date'");

if ($check->num_rows == 0) {

    $conn->query("INSERT INTO attendance(student_id, date, time, status)
                  VALUES('$student_id','$date','$time','Present')");

    echo "<h3 style='color:green;'>Attendance Marked Successfully</h3>";

} else {

    echo "<h3 style='color:orange;'>Attendance Already Marked Today</h3>";
}

// Auto redirect after 3 seconds
echo "<script>
setTimeout(function(){
    window.location.href='scan.php';
},3000);
</script>";
?>
