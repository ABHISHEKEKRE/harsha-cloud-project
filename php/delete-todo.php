<?php
include 'db.php';  // Include your DB connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $id = intval($_POST['id']); 
    $sql = "DELETE FROM Todos WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        // Redirect back to the list page after deletion
        header('Location: ../student-todo-list.php'); // Adjust path as needed
        exit;
    } else {
        echo "Error deleting task: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>
