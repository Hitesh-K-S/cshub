<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include '../db_connection.php';

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Process login form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input data
    $rollNumber = sanitize_input($_POST["rollNo"]);
    $password = sanitize_input($_POST["password"]);

    // Query to retrieve hashed password for the given roll number
    $query = "SELECT roll_no, password FROM credentials WHERE roll_no = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $rollNumber);
    $stmt->execute();

    // Check for errors in the prepared statement
    if (!$stmt) {
        die("Error in the prepared statement: " . $conn->error);
    }

    $result = $stmt->get_result();

    // Check if a row with the given roll number exists
    if ($result->num_rows > 0) {
        // Fetch the hashed password from the result set
        $row = $result->fetch_assoc();
        $hashedPassword = $row["password"];

        // Verify the entered password against the hashed password
        if (password_verify($password, $hashedPassword)) {
            // Passwords match, login successful

            // Set session variable
            $_SESSION["rollNo"] = $rollNumber;

            // Close the statement and connection
            $stmt->close();
            $conn->close();

            echo '<script>alert("Login successful");</script>';
            // Redirect to the student dashboard or another page
            header('Location: ../student_dash/student_dashboard.php');
            exit();
        } else {
            // Incorrect password
            redirectToLogin("Incorrect Credentials");
        }
    } else {
        // No user found with the given roll number
        redirectToLogin("Incorrect Credentials");
    }
}

// Close the statement and connection if not already closed
if (isset($stmt)) {
    $stmt->close();
}

$conn->close();

function redirectToLogin($message) {
    echo '<script>alert("' . $message . '");</script>';
    echo '<script>window.location.href = "login.html";</script>';
    exit();
}
?>
