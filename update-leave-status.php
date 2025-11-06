<?php
include 'php/db.php';

$id = $_GET['id'];
$status = $_GET['status'];

$sql = "UPDATE leave_requests SET status='$status' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: view-leave-requests.php");
} else {
    echo "Error updating status: " . $conn->error;
}
?>
