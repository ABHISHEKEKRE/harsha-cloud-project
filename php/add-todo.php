<?php
session_start();
include 'db.php';

if (!isset($_SESSION['sturegno'])) {
    echo "Unauthorized access.";
    exit;
}
$name = $_SESSION['student'];
$regno = $_SESSION['sturegno'];
$todo = $_POST['todo'];

$sql = "INSERT INTO todos (name, registration_number, todo_content) 
        VALUES ('$name', '$regno','$todo')";

if ($conn->query($sql)) {
    echo "Student added successfully";
} else {
    echo "Error: " . $conn->error;
}
?>
