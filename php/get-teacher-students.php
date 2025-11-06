<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

if (!isset($_SESSION['teacherregno']) || !isset($_SESSION['subject'])) {
    echo "Unauthorized";
    exit;
}

$regno = $_SESSION['teacherregno'];
$subject = $_SESSION['subject'];

$sql = "SELECT student, sturegno, marks FROM students 
        WHERE teacherregno = '$regno' AND subject = '$subject'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr><th>Student Name</th><th>Register No</th><th>Marks</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['student']}</td>
                <td>{$row['sturegno']}</td>
                <td>{$row['marks']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No students found.";
}
?>
