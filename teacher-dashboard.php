<?php
session_start();
include 'php/db.php';

if (!isset($_SESSION['teacherregno'])) {
    echo "Please login.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Teacher Dashboard</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <h2>Welcome, <?php echo $_SESSION['teacher']; ?>!</h2>

    <!-- View My Students' Marks -->
    <h3>My Student Marks</h3>
    <div id="student-marks">
      <table class="table-styled">
        <tr>
          <th>Student</th>
          <th>Register No</th>
          <th>Marks</th>
          <th>Action</th>
        </tr>
        <?php
        $regno = $_SESSION['teacherregno'];
        $subject = $_SESSION['subject'];

        $sql = "SELECT student, sturegno, marks FROM students 
                WHERE teacherregno = '$regno' AND subject = '$subject'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['student']}</td>
                        <td>{$row['sturegno']}</td>
                        <td>{$row['marks']}</td>
                        <td>
                          <a href='php/edit-marks.php?sturegno={$row['sturegno']}&subject=$subject' target='_blank'>Edit Marks</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No students found.</td></tr>";
        }
        ?>
      </table>
    </div>

    <!-- View Queries -->
    <h3>Student Queries</h3>
    <div id="teacher-queries">
      <?php include 'php/get-teacher-queries.php'; ?>
    </div>

    <br><br>
    <h3>Account</h3><br>
    <a href="change-teacher-password.html" class="role-card">🔒 Change Password</a><br><br><br>
    <div class="dashboard-options">
      <a href="view-leave-requests.php" class="role-card">View Leave Requests</a>
    </div><br><br><br>
    <div class="dashboard-options">
      <a href="teacher_announcements.php" class="role-card">📢 Post Announcement</a>
    </div><br><br><br><br>
    <a href="php/logout.php" class="role-card" style="display:inline-block;">Logout</a>
  </div>
</body>
</html>
