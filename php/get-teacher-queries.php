<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

if (!isset($_SESSION['teacherregno'])) {
    echo "Unauthorized";
    exit;
}

$teacherregno = $_SESSION['teacherregno'];

$sql = "SELECT id, sturegno, student, subject, query 
        FROM queries 
        WHERE teacherregno = '$teacherregno'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table class='table-styled'>";
    echo "<tr><th>Student</th><th>Reg No</th><th>Subject</th><th>Query</th><th>Action</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['student']}</td>
                <td>{$row['sturegno']}</td>
                <td>{$row['subject']}</td>
                <td>{$row['query']}</td>
                <td>
                    <form method='post' action='php/delete-query.php' onsubmit='return confirm(\"Are you sure?\")'>
                        <input type='hidden' name='id' value='{$row['id']}'>
                        <button type='submit'>Delete</button>
                    </form>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No queries found.";
}
?>
