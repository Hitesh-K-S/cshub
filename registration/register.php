<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cshub";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input data
    $firstName = sanitize_input($_POST["firstName"]);
    $lastName = sanitize_input($_POST["lastName"]);
    $email = sanitize_input($_POST["email"]);
    $mobileNumber = sanitize_input($_POST["mobileNo"]);
    $rollNumber = sanitize_input($_POST["rollNo"]); // Using roll number instead of prn number
    $address = sanitize_input($_POST["address"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT); // Hash the password

    // Validate mobile number
    if (!is_numeric($mobileNumber) || strlen($mobileNumber) != 10) {
        echo '<script>alert("Invalid mobile number.");</script>';
        echo '<script>window.location.href = "Register.html";</script>';
        exit();
    }

    // Validate roll number
    if (!is_numeric($rollNumber) || strlen($rollNumber) > 3) {
        echo '<script>alert("Invalid roll number.");</script>';
        echo '<script>window.location.href = "Register.html";</script>';
        exit();
    }

    // Validate password match
    if ($_POST["password"] !== $_POST["confirmPassword"] || strlen($_POST["password"]) < 8) {
        echo '<script>alert("Invalid password or passwords do not match.");</script>';
        echo '<script>window.location.href = "Register.html";</script>';
        exit();
    }

    // Check if roll number already exists
    $check_sql = "SELECT * FROM student_info, credentials WHERE student_info.roll_no = ? OR credentials.roll_no = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ss", $rollNumber,$rollNumber);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        // Display error message for duplicate roll number
        echo '<script>alert("Roll number already exists. Please use a unique roll number.");</script>';
        echo '<script>window.location.href = "Register.html";</script>';
    } else {
        $insert_student_info_sql = "INSERT INTO student_info (first_name, last_name, email, mobile_number, roll_no, address)
        VALUES (?, ?, ?, ?, ?, ?)";
        $insert_student_info_stmt = $conn->prepare($insert_student_info_sql);
        $insert_student_info_stmt->bind_param("ssssss", $firstName, $lastName, $email, $mobileNumber, $rollNumber, $address);

        if ($insert_student_info_stmt->execute()) {
            // Insert data into credentials table
            $insert_credentials_sql = "INSERT INTO credentials (roll_no, password) VALUES (?, ?)";
            $insert_credentials_stmt = $conn->prepare($insert_credentials_sql);
            $insert_credentials_stmt->bind_param("ss", $rollNumber, $password);

            if ($insert_credentials_stmt->execute()) {
                // Registration successful
                echo '<script>alert("Registration successful");</script>';
                // Redirect to login page after showing the alert
               echo '<script>window.location.href = "../login/login.html";</script>';
                exit();
            } else {
                echo "Error inserting credentials: " . $conn->error;
            }

            $insert_credentials_stmt->close();
        } else {
            echo "Error inserting data into student_info: " . $conn->error;
        }

        $insert_student_info_stmt->close();
    }

    $check_stmt->close();
    $conn->close();
}
?>
