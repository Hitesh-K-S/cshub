<?php
// Include database connection file
include '/xampp/htdocs/myproject/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll_no = $_POST['roll_no'];
    $subject = $_POST['subject'];
    $marks = $_POST['marks'];
    $semester = $_POST['semester'];

    // Validate and sanitize input as needed

    try {
        // Insert new exam result into the database
        $sql = "INSERT INTO exam_results (roll_no, subject, marks, semester) VALUES ('$roll_no', '$subject', $marks, $semester)";
        $conn->query($sql);

        // Redirect after successful insertion
        echo '<script>alert("Result Added");</script>';
        echo '<script>window.location.href = "../admin_dashboard.php?page=test_result";</script>';
        exit();
    } catch (mysqli_sql_exception $e) {
        // Check if the error is due to a duplicate entry
        if ($e->getCode() == 1062) {
            echo '<script>alert("Result already exists for the selected roll number, subject, and semester.");</script>';
            echo '<script>window.location.href = "../admin_dashboard.php?page=test_result";</script>';
            exit();
        } else {
            echo "Error: " . $e->getMessage();
        }
    }
}

// Close the database connection
$conn->close();
?>
