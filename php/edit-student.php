<?php
include 'db.php';

$regno = $_POST['sturegno'];
$name = $_POST['student'];
$teacherregno = $_POST['teacherregno'];
$subject = $_POST['subject'];

$sql = "UPDATE students SET 
        student = IF('$name' != '', '$name', student),
        teacherregno = IF('$teacherregno' != '', '$teacherregno', teacherregno),
        subject = IF('$subject' != '', '$subject', subject)
        WHERE sturegno = '$regno'";

if ($conn->query($sql)) {
    echo "Student updated successfully";
} else {
    echo "Error: " . $conn->error;
}
?>
