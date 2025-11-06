<?php
include 'db.php';

$regno = $_POST['teacherregno'];
$name = $_POST['teacher'];
$subject = $_POST['subject'];

$sql = "UPDATE teachers SET 
        teacher = IF('$name' != '', '$name', teacher),
        subject = IF('$subject' != '', '$subject', subject)
        WHERE teacherregno = '$regno'";

if ($conn->query($sql)) {
    echo "Teacher updated successfully";
} else {
    echo "Error: " . $conn->error;
}
?>
