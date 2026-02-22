<?php
include 'config.php';
//include 'phpqrcode/qrlib.php';

if(isset($_POST['import'])){

    if($_FILES['file']['name']){
        
        $filename = $_FILES['file']['tmp_name'];
        $file = fopen($filename, "r");

        // Skip first row (CSV header)
        fgetcsv($file);

        while(($row = fgetcsv($file, 1000, ",")) !== FALSE){

            $student_id = $row[0];
            $fullname   = $row[1];
            $department = $row[2];

            // Check duplicate
            $check = $conn->query("SELECT * FROM students WHERE student_id='$student_id'");
            if($check->num_rows == 0){

                $qr_data = $student_id;
                $qr_file = "qrcodes/".$student_id.".png";

                QRcode::png($qr_data, $qr_file);

                $sql = "INSERT INTO students(student_id, fullname, department, qr_code)
                        VALUES('$student_id','$fullname','$department','$qr_file')";
                $conn->query($sql);
            }
        }

        fclose($file);
        echo "<script>alert('Students Imported Successfully');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Import Students</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Import Students (CSV)</h3>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" class="form-control mb-3" accept=".csv" required>
    <button name="import" class="btn btn-primary">Import</button>
</form>

<br>
<p><strong>CSV Format Example:</strong></p>
<pre>
student_id,fullname,department
IT001,Abebe Kebede,Computer Science
IT002,Marta Tesfaye,Information Technology
</pre>

<a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>

</body>
</html>
