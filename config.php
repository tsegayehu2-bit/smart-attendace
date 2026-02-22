<?php
$conn = new mysqli("localhost", "root", "", "smart_attendance");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
