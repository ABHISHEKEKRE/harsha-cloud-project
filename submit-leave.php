<?php
session_start();
include 'php/db.php';

if (!isset($_SESSION['sturegno'])) {
    echo "Unauthorized access.";
    exit;
}

$studentregno = $_SESSION['sturegno'];
$teacherregno = $_POST['teacherregno'];
$reason = $_POST['reason'];

$sql = "INSERT INTO leave_requests (studentregno, teacherregno, reason)
        VALUES ('$studentregno', '$teacherregno', '$reason')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Leave request submitted successfully!'); window.location.href='student-dashboard.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>
