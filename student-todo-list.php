<!DOCTYPE html>
<html>
<head>
  <title>Student Result Management System</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h3>Add a task to do:</h3>
    <form action="php/add-todo.php" method="post">
      <textarea name="todo" placeholder="write the task you need to do..." required></textarea>
      <button type="submit">Submit Query</button>
    </form>
  <h3>Account</h3>
  <?php
  include 'php/db.php';
  $sql = "SELECT id, name, registration_number, todo_content, created_at FROM Todos";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
          echo '<div style="border:1px solid #ccc; padding:12px; margin-bottom:10px; border-radius:6px; background:#f9f9f9; display:flex; justify-content:space-between; align-items:center; font-family: Arial, sans-serif;">';

          echo '<div>
                  <strong>ID:</strong> ' . htmlspecialchars($row["id"]) . '<br>
                  <strong>Name:</strong> ' . htmlspecialchars($row["name"]) . '<br>
                  <strong>Registration Number:</strong> ' . htmlspecialchars($row["registration_number"]) . '<br>
                  <strong>Todo:</strong> ' . htmlspecialchars($row["todo_content"]) . '<br>
                  <small><em>Created At: ' . htmlspecialchars($row["created_at"]) . '</em></small>
                </div>';

          // Edit button (link to edit page)
          echo '<div>
                  <a href="php/edit-todo.php?id=' . $row["id"] . '" 
                    style="margin-right:10px; background-color:#3498db; color:white; padding:8px 12px; border-radius:4px; text-decoration:none; font-weight:bold;">
                    Edit
                  </a>';

          // Remove button
          echo '<form method="post" action="php/delete-todo.php" style="display:inline;">
                  <input type="hidden" name="id" value="' . htmlspecialchars($row["id"]) . '">
                  <button type="submit" 
                          style="background-color:#e74c3c; border:none; color:white; padding:8px 12px; border-radius:4px; cursor:pointer; font-weight:bold;"
                          onclick="return confirm(\'Are you sure you want to delete this task?\')">
                    Remove
                  </button>
                </form>
                </div>';

          echo '</div>';
      }
  } else {
      echo "No records found";
  }

  // Close the connection
  $conn->close();
  ?>
  <script src="js/script.js" defer></script>
</body>
</html>
