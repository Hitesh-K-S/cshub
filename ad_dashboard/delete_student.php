<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['roll_no'])) {
    // Include the database connection file
    include '/xampp/htdocs/myproject/db_connection.php';

    // Sanitize the input
    $roll_no = mysqli_real_escape_string($conn, $_POST['roll_no']);

    // Use prepared statement to prevent SQL injection
    $sql = "DELETE FROM student_info WHERE roll_no = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $roll_no);

    if ($stmt->execute()) {
        echo '<script>alert("Student with Roll no: ' . $roll_no . ' deleted successfully.");</script>';
        echo '<script>window.location.href = "admin_dashboard.php";</script>';
        exit();
    } else {
        echo "Error deleting student: " . $stmt->error;
    }

    // Close the prepared statement
    $stmt->close();
    
    // Close the database connection
    $conn->close();
} else {
    // Redirect to the admin dashboard if the form is not submitted properly
    header('Location: admin_dashboard.php');
    exit();
}

?>