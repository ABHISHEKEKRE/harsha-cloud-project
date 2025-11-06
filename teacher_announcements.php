<?php
session_start();
include 'php/db.php';

// Example: teacher_regno stored in session after login
$teacher_regno = $_SESSION['teacherregno'] ?? 'T001'; // fallback if not set

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $message = $_POST['message'];

    $sql = "INSERT INTO announcements (teacher_regno, title, message)
            VALUES ('$teacher_regno', '$title', '$message')";
    if ($conn->query($sql)) {
        echo "<script>alert('Announcement added successfully!');</script>";
    } else {
        echo "<script>alert('Error adding announcement.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Post Announcement</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <a href="teacher-dashboard.php" class="home-button">🏠 Dashboard</a>
  <div class="container">
    <h2>Post a New Announcement</h2>
    <form method="POST">
      <input type="text" name="title" placeholder="Enter Title" required>
      <textarea name="message" rows="4" placeholder="Enter Announcement Message" required></textarea>
      <button type="submit">Post Announcement</button>
    </form>
  </div>
</body>
</html>
