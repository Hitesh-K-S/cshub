<?php

if (isset($_SESSION['username'])) {
    // Admin is logged in
    $adminUsername = $_SESSION['username'];
    // Other actions or validations can be performed here
    }
else {
    // Admin is not logged in, redirect to login page or take appropriate action
    header('Location:/myproject/login/admin_login.html');
    exit();
    }
include 'get_attendance.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Attendance</title>
    <link rel="stylesheet" href="../adm_style.css">
    
</head>
<body>
    <div class="container">
        <h2>View Attendance</h2>

        <form action="admin_dashboard.php?page=view_attendance" method="POST">
            <label for="roll_no">Roll No:</label>
            <input type="text" id="roll_No" name="roll_No" pattern="\d{1,3}" title="Roll number should be 1 to 3 digits" required>

            <label for="start_date">Start Date:</label>
            <input type="date" id="start_date" name="start_date" required>

            <label for="end_date">End Date:</label>
            <input type="date" id="end_date" name="end_date" required>

            <button type="submit">View Individual Attendance</button>
        </form>
       
        <hr>

        <form action="admin_dashboard.php?page=view_attendance" method="POST">
            <label for="class_start_date">Class Start Date:</label>
            <input type="date" id="class_start_date" name="class_start_date" required>

            <label for="class_end_date">Class End Date:</label>
            <input type="date" id="class_end_date" name="class_end_date" required>

            <button type="submit">View Entire Class Attendance</button>
        </form>

        <!-- Display feedback message for entire class attendance -->
        
    </div>
</body>
</html>
