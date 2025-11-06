<?php
include 'db.php'; // Adjust path if necessary

if (!isset($_GET['id'])) {
    die('Invalid request.');
}

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update todo content
    $updatedTodo = $conn->real_escape_string($_POST['todo_content']);
    $updateSql = "UPDATE Todos SET todo_content = '$updatedTodo' WHERE id = $id";

    if ($conn->query($updateSql) === TRUE) {
        // Redirect back to todo list after update
        header('Location: student-todo-list.php'); 
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
} else {
    // Fetch existing todo data to show in form
    $sql = "SELECT todo_content FROM Todos WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $todoContent = htmlspecialchars($row['todo_content']);
    } else {
        die('Task not found.');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Todo</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        textarea { width: 100%; height: 100px; padding: 10px; font-size: 16px; }
        button { padding: 10px 20px; font-size: 16px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #2980b9; }
        a { display: inline-block; margin-top: 10px; color: #3498db; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<h2>Edit Todo Task</h2>
<form method="post">
    <textarea name="todo_content" required><?= $todoContent ?></textarea><br><br>
    <button type="submit">Update Task</button>
</form>

<a href="student-todo-list.php">← Back to Todo List</a>

</body>
</html>
