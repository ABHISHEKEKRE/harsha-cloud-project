<?php
session_start();
include 'php/db.php';

if (!isset($_SESSION['sturegno'])) {
    echo "Unauthorized access.";
    exit;
}

$studentregno = $_SESSION['sturegno'];
$result = $conn->query("SELECT * FROM leave_requests WHERE studentregno='$studentregno' ORDER BY request_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Leave Requests</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <a href="student-dashboard.php" class="home-button">🏠 Home</a>

  <div class="container">
    <h2>My Leave Requests</h2>
    <table class="table-styled">
      <tr>
        <th>Teacher Reg No</th>
        <th>Reason</th>
        <th>Status</th>
        <th>Requested On</th>
      </tr>

      <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= htmlspecialchars($row['teacherregno']) ?></td>
        <td><?= htmlspecialchars($row['reason']) ?></td>
        <td><?= htmlspecialchars($row['status']) ?></td>
        <td><?= htmlspecialchars($row['request_date']) ?></td>
      </tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>
