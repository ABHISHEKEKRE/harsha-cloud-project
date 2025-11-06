<?php
session_start();
if (!isset($_SESSION['sturegno'])) {
    echo "Unauthorized access.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Leave Request</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <a href="student-dashboard.php" class="home-button">🏠 Home</a>

  <div class="container">
    <h2>Submit Leave Request</h2>
    <form action="submit-leave.php" method="POST">
      <label>Teacher Reg No:</label>
      <input type="text" name="teacherregno" required>

      <label>Reason for Leave:</label>
      <textarea name="reason" rows="4" required></textarea>

      <button type="submit">Submit Request</button>
    </form>
  </div>
</body>
</html>
