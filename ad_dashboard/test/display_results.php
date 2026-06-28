<?php
        session_start();
        if (isset($_SESSION['username'])) {
            // Admin is logged in
            $adminUsername = $_SESSION['username'];
            // Other actions or validations can be performed here
        } else {
            // Admin is not logged in, redirect to login page or take appropriate action
            header('Location:/myproject/login/admin_login.html');
            exit();
        }
    ?>

    
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Exam Results</title>
    <!-- Add any additional styles or scripts if needed -->
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <?php
    // Include database connection file
    include '/xampp/htdocs/myproject/db_connection.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $display_semester = $_POST['display_semester'];

        // Validate and sanitize input as needed

        // Display exam results based on the selected semester
        $sql_display_results = "SELECT * FROM exam_results WHERE semester = $display_semester";
        $result_display_results = $conn->query($sql_display_results);

        if ($result_display_results->num_rows > 0) {
            echo "<h3>Test Results for Semester $display_semester</h3>";
            echo "<table>";
            echo "<tr><th>ID</th><th>Roll Number</th><th>Subject</th><th>Marks</th><th>Semester</th></tr>";

            while ($row_display_results = $result_display_results->fetch_assoc()) {
                echo "<tr><td>{$row_display_results['id']}</td><td>{$row_display_results['roll_no']}</td><td>{$row_display_results['subject']}</td><td>{$row_display_results['marks']}</td><td>{$row_display_results['semester']}</td></tr>";
            }

            echo "</table>";
        } else {
            echo "<p>No test results available for Semester $display_semester.</p>";
        }
    }

    // Close the database connection
    $conn->close();
    ?>

      <!-- Back button -->
      <button onclick="goBack()">Go Back</button>

<script>
    // JavaScript function to go back to the previous page
    function goBack() {
        window.history.back();
    }
</script>
</body>
</html>
