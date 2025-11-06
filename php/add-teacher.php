<?php
include 'db.php';

$name = $_POST['teacher'];
$regno = $_POST['teacherregno'];
$subject = $_POST['subject'];

$sql = "INSERT INTO teachers (teacher, teacherregno, subject) 
        VALUES ('$name', '$regno', '$subject')";

if ($conn->query($sql)) {
    echo "Teacher added successfully";
} else {
    echo "Error: " . $conn->error;
}
?>
