<?php
session_start();
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

if ($username === 'admin' && $password === 'admin') {
    header("Location: ../admin-dashboard.html");
} else {
    echo "Invalid admin credentials";
}
?>
