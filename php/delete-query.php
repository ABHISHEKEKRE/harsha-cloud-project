<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

if (!isset($_SESSION['teacherregno'])) {
    echo "Unauthorized access.";
    exit;
}

$id = $_POST['id'];
$teacherregno = $_SESSION['teacherregno'];

// Ensure the query belongs to the logged-in teacher
$sql = "DELETE FROM queries WHERE id = '$id' AND teacherregno = '$teacherregno'";

if ($conn->query($sql)) {
    echo "Query deleted successfully. <a href='../teacher-dashboard.php'>Go back</a>";
} else {
    echo "Error: " . $conn->error;
}
?>
