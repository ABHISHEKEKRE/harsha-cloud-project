<?php
session_start();
include 'db.php';

if (!isset($_SESSION['teacherregno'])) {
    echo "Unauthorized access";
    exit;
}

if (!isset($_GET['sturegno']) || !isset($_GET['subject'])) {
    echo "Invalid request.";
    exit;
}

$sturegno = $_GET['sturegno'];
$subject = $_GET['subject'];
$teacherregno = $_SESSION['teacherregno'];
$sql = "SELECT student, sturegno, marks FROM students 
        WHERE sturegno = '$sturegno' AND subject = '$subject' AND teacherregno = '$teacherregno'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Student not found or not assigned to you.";
    exit;
}

$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_marks = $_POST['marks'];

    $update_sql = "UPDATE students SET marks = '$new_marks' 
                   WHERE sturegno = '$sturegno' AND subject = '$subject' AND teacherregno = '$teacherregno'";
    if ($conn->query($update_sql) === TRUE) {
        echo "<p>✅ Marks updated successfully!</p>";
    } else {
        echo "<p>❌ Error updating marks: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Marks</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <div class="container">
    <h2>Edit Marks for <?php echo $row['student']; ?> (<?php echo $row['sturegno']; ?>)</h2>

    <form method="post">
      <label>Marks:</label>
      <input type="number" name="marks" value="<?php echo $row['marks']; ?>" min="0" max="100" required>
      <br><br>
      <button type="submit">Update</button>
    </form>

    <br>
    <a href="../teacher-dashboard.php" target="_self">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
