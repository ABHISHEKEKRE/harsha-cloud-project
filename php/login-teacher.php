<?php
session_start();
include 'db.php';

$teacherregno = $_POST['teacherregno'];
$password = $_POST['password'];

$sql = "SELECT * FROM teachers WHERE teacherregno='$teacherregno' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $teacher = $result->fetch_assoc();
    $_SESSION['teacherregno'] = $teacher['teacherregno'];
    $_SESSION['teacher'] = $teacher['teacher'];
    $_SESSION['subject'] = $teacher['subject'];
    header("Location: ../teacher-dashboard.php");
} else {
    echo "Invalid credentials";
}
?>
