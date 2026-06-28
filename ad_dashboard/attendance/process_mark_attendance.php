<?php
include '/xampp/htdocs/myproject/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['date']) && isset($_POST['status'])) {
        $date = $_POST['date'];
        $attendanceStatus = $_POST['status'];

        foreach ($attendanceStatus as $roll_no => $status) {
            // Convert the status to a boolean value
            $attended = ($status === 'present') ? 1 : 0;

            // Use prepared statements for better security
            $stmt = $conn->prepare("INSERT INTO attendance (roll_no, date, attended) 
                                    VALUES (?, ?, ?) 
                                    ON DUPLICATE KEY UPDATE attended = ?");
            $stmt->bind_param("issi", $roll_no, $date, $attended, $attended);

            if (!$stmt->execute()) {
                // Log the error message for debugging
                error_log("Error inserting/updating attendance: " . $stmt->error);
                $errorMessage = "Error processing attendance data. Please try again.";
                break;  // Exit the loop on the first error
            }
        }

        // Check if any error occurred during the loop
        if (!isset($errorMessage)) {
            $successMessage = "Attendance marked successfully!";
        }
    } else {
        $errorMessage = "Error: Incomplete or missing data. Please make sure you have selected a date and marked attendance for at least one student.";
    }
} else {
    $errorMessage = "Error: Invalid request method. Please use a POST request to submit attendance data.";
}

// Close the prepared statement
if (isset($stmt)) {
    $stmt->close();
}

// Display appropriate messages and redirect
if (isset($errorMessage)) {
    echo "<script>
            alert('$errorMessage');
            window.location.href = '../admin_dashboard.php?page=mark_attendance';
          </script>";
} elseif (isset($successMessage)) {
    echo "<script>
            alert('$successMessage');
            window.location.href = '../admin_dashboard.php?page=mark_attendance';
          </script>";
}

$conn->close();
exit;
?>
