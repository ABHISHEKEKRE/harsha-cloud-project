<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

if (!isset($_SESSION['teacherregno']) || !isset($_SESSION['subject'])) {
    echo "Unauthorized access.";
    exit;
}

$teacherregno = $_SESSION['teacherregno'];
$subject = $_SESSION['subject'];

// Check if marks array exists
if (!isset($_POST['marks']) || !is_array($_POST['marks'])) {
    echo "No marks submitted.";
    exit;
}

$marks = $_POST['marks'];
$success = 0;
$fail = 0;

foreach ($marks as $sturegno => $newMarks) {
    // Validate: only update marks for this teacher + subject
    $checkSql = "SELECT * FROM students 
                 WHERE sturegno = '$sturegno' AND teacherregno = '$teacherregno' AND subject = '$subject'";

    $checkResult = $conn->query($checkSql);
    if ($checkResult->num_rows > 0) {
        $updateSql = "UPDATE students SET marks = '$newMarks' WHERE sturegno = '$sturegno'";
        if ($conn->query($updateSql)) {
            $success++;
        } else {
            $fail++;
        }
    } else {
        $fail++;
    }
}

echo " $success marks updated.  $fail failed.<br><a href='../teacher-dashboard.php'>Back to Dashboard</a>";
?>
