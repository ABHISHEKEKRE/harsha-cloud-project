<?php
session_start();
include 'db.php';

if (!isset($_SESSION['sturegno'])) {
    echo "Unauthorized access.";
    exit;
}

$sturegno = $_SESSION['sturegno'];
$old = $_POST['old_password'];
$new = $_POST['new_password'];
$confirm = $_POST['confirm_password'];

if ($new !== $confirm) {
    echo "New password and confirm password do not match.";
    exit;
}

// Verify old password
$sql = "SELECT password FROM students WHERE sturegno = '$sturegno'";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

if ($data['password'] !== $old) {
    echo "Incorrect current password.";
    exit;
}

// Update to new password
$update = "UPDATE students SET password = '$new' WHERE sturegno = '$sturegno'";
if ($conn->query($update)) {
    echo "Password changed successfully.";
} else {
    echo "Error updating password: " . $conn->error;
}
?>
