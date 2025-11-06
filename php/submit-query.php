<?php
session_start();
include 'db.php';

if (!isset($_SESSION['sturegno']) || !isset($_SESSION['student'])) {
    echo "Session expired. Please login again.";
    exit;
}

$sturegno = $_SESSION['sturegno'];
$student = $_SESSION['student'];
$subject = $_POST['subject'];
$teacherregno = $_POST['teacherregno'];
$query = $_POST['query'];

$sql = "INSERT INTO queries (sturegno, student, subject, teacherregno, query)
        VALUES ('$sturegno', '$student', '$subject', '$teacherregno', '$query')";

if ($conn->query($sql)) {
    echo "Query submitted";
} else {
    echo "Error: " . $conn->error;
}
?>
