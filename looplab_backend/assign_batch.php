<?php
include "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = intval($_POST['student_id']);
    $batch_id = intval($_POST['batch_id']);

    // Fetch the student's course
    $student_query = mysqli_query($conn, "SELECT course FROM students WHERE id=$student_id");
    if ($student_row = mysqli_fetch_assoc($student_query)) {
        $course = $student_row['course'];

        // Validate batch_id belongs to student's course
        $batch_query = mysqli_query($conn, "SELECT id FROM batches WHERE id=$batch_id AND course_name='$course'");
        if (mysqli_num_rows($batch_query) > 0) {
            // Update students.batch_id
            mysqli_query($conn, "UPDATE students SET batch_id=$batch_id WHERE id=$student_id");
        }
    }
}

header("Location: admin_dashboard.php");
exit();
?>
