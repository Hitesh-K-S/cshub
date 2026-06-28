<?php
// Include database connection file
include '/xampp/htdocs/myproject/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $result_id = $_POST['result_id'];

    // Validate and sanitize input as needed

    // Delete exam result from the database
    $sql = "DELETE FROM exam_results WHERE id = $result_id";

    if ($conn->query($sql) === TRUE) {
        echo '<script>alert("Result Deleted Successfully");</script>';
        // Redirect after showing the alert
        echo '<script>window.location.href = "../admin_dashboard.php?page=test_result";</script>';
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close the database connection
$conn->close();
?>
