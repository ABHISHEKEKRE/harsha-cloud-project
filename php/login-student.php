<?php
session_start();
include 'db.php';

$sturegno = $_POST['sturegno'];
$password = $_POST['password'];

$sql = "SELECT * FROM students WHERE sturegno='$sturegno' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $student = $result->fetch_assoc();
    $_SESSION['sturegno'] = $student['sturegno'];
    $_SESSION['student'] = $student['student'];
    header("Location: ../student-dashboard.php");
} else {
    echo "Invalid credentials";
}
?>
