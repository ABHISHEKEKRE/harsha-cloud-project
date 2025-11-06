<?php
include 'db.php';

$name = $_POST['student'];
$regno = $_POST['sturegno'];
$teacherregno = $_POST['teacherregno'];
$subject = $_POST['subject'];

$sql = "INSERT INTO students (student, sturegno, teacherregno, subject) 
        VALUES ('$name', '$regno', '$teacherregno', '$subject')";

if ($conn->query($sql)) {
    echo "Student added successfully";
} else {
    echo "Error: " . $conn->error;
}
?>
