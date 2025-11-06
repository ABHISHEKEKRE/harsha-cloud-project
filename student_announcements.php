<?php
session_start();
include 'php/db.php';

// Fetch all announcements (newest first)
$sql = "SELECT * FROM announcements ORDER BY date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Announcements</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <a href="student-dashboard.php" class="home-button">🏠 Dashboard</a>
  <div class="container">
    <h2>Latest Announcements</h2>

    <?php if ($result->num_rows > 0) { ?>
      <table class="table-styled">
        <tr>
          <th>Title</th>
          <th>Message</th>
          <th>Posted By</th>
          <th>Date</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
          <tr>
            <td><?= htmlspecialchars($row['title']); ?></td>
            <td><?= nl2br(htmlspecialchars($row['message'])); ?></td>
            <td><?= htmlspecialchars($row['teacher_regno']); ?></td>
            <td><?= $row['date']; ?></td>
          </tr>
        <?php } ?>
      </table>
    <?php } else { ?>
      <p>No announcements available yet.</p>
    <?php } ?>
  </div>
</body>
</html>
