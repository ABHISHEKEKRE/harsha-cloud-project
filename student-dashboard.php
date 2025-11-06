<?php
session_start();
include 'php/db.php';

if (!isset($_SESSION['sturegno'])) {
    echo "Please log in to view your dashboard.";
    exit;
}

$sturegno = $_SESSION['sturegno'];

$sql = "SELECT student, subject, teacherregno, marks FROM students WHERE sturegno = '$sturegno'";
$result = $conn->query($sql);
$studentData = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="container">
    <h2>Welcome, <?php echo $studentData['student']; ?></h2>

    <h3>Your Academic Details</h3>
    <table class="table-styled">
    <tr>
      <th>Subject</th>
      <th>Teacher Reg No</th>
      <th>Marks</th>
    </tr>
    <tr>
      <td><?php echo $studentData['subject']; ?></td>
      <td><?php echo $studentData['teacherregno']; ?></td>
      <td><?php echo $studentData['marks']; ?></td>
    </tr>
  </table>


    <h3>Ask a Query</h3>
    <form action="php/submit-query.php" method="post">
      <input type="text" name="subject" placeholder="Subject" required>
      <input type="text" name="teacherregno" placeholder="Teacher Reg No" required>
      <textarea name="query" placeholder="Write your query here..." required></textarea>
      <button type="submit">Submit Query</button>
    </form>
    <h3>Account</h3>
    <a href="change-student-password.html" class="role-card" style="display:inline-block;">🔒 Change Password</a><br><br><br>
    <a href="student-todo-list.php" class="role-card">student-do-list</a><br><br>
    <br><br>
    <div class="dashboard-options">
      <a href="leave-request.php" class="role-card">Request Leave</a>
      <a href="my-leaves.php" class="role-card">View Leave Status</a>
    </div><br><br><br>
    <div class="dashboard-options">
      <a href="student_announcements.php" class="role-card">📢 View Announcements</a>
    </div><br><br><br><br>
    <a href="php/logout.php" class="role-card" >Logout</a>
  </div>
</body>
</html>
