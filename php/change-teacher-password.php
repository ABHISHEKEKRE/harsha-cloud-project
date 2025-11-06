<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

if (!isset($_SESSION['teacherregno'])) {
    echo "Unauthorized access.";
    exit;
}

$regno = $_SESSION['teacherregno'];
$old = $_POST['old_password'];
$new = $_POST['new_password'];
$confirm = $_POST['confirm_password'];

if ($new !== $confirm) {
    echo "New and confirm passwords do not match.";
    exit;
}

$sql = "SELECT password FROM teachers WHERE teacherregno = '$regno'";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

if ($data['password'] !== $old) {
    echo "Incorrect old password.";
    exit;
}

$update = "UPDATE teachers SET password = '$new' WHERE teacherregno = '$regno'";
if ($conn->query($update)) {
    echo "Password updated successfully.";
} else {
    echo "Error: " . $conn->error;
}
?>
