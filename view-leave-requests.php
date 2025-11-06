<?php
session_start();
include 'php/db.php';

if (!isset($_SESSION['teacherregno'])) {
    echo "Unauthorized access.";
    exit;
}

$teacherregno = $_SESSION['teacherregno'];
$result = $conn->query("SELECT * FROM leave_requests WHERE teacherregno='$teacherregno' ORDER BY request_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Leave Requests</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <a href="teacher-dashboard.php" class="home-button">🏠 Home</a>

  <div class="container">
    <h2>Student Leave Requests</h2>
    <table class="table-styled">
      <tr>
        <th>Student Reg No</th>
        <th>Reason</th>
        <th>Status</th>
        <th>Action</th>
      </tr>

      <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= htmlspecialchars($row['studentregno']) ?></td>
        <td><?= htmlspecialchars($row['reason']) ?></td>
        <td><?= htmlspecialchars($row['status']) ?></td>
        <td>
          <?php if ($row['status'] == 'Pending') { ?>
            <a href="update-leave-status.php?id=<?= $row['id'] ?>&status=Accepted">✅ Accept</a> |
            <a href="update-leave-status.php?id=<?= $row['id'] ?>&status=Rejected">❌ Reject</a>
          <?php } else { echo $row['status']; } ?>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>
