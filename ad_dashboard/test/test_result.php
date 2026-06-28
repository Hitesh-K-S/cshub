<?php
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
    <title>Test Results</title>
    <!-- Add any additional styles or scripts if needed -->
    <style>
        .container {
            max-width: 800px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        form {
            margin-top: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        select, input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #d9b7ad; /* Light brown border color */
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            background-color: #bf6957; /* Warm red button color */
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #8e4d46; /* Darker red on hover */
        }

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
    <div class="container">
        <h2>Test Results</h2>

        <!-- Add a form to add new exam results -->
        <form action="test/add_result.php" method="post">
            <label for="roll_no">Roll Number:</label>
            <select id="roll_no" name="roll_no" required>
                <!-- Populate with existing student roll numbers -->
                <?php
                include '/xampp/htdocs/myproject/db_connection.php';

                $sql_students = "SELECT roll_no FROM student_info";
                $result_students = $conn->query($sql_students);

                if ($result_students->num_rows > 0) {
                    while ($row_students = $result_students->fetch_assoc()) {
                        echo "<option value='{$row_students['roll_no']}'>{$row_students['roll_no']}</option>";
                    }
                }
                ?>
            </select>

            <label for="subject">Subject:</label>
            <input type="text" id="subject" name="subject" required>

            <label for="marks">Marks:</label>
            <input type="number" id="marks" name="marks" required>

            <label for="semester">Semester:</label>
            <select id="semester" name="semester" required>
                <!-- Options from 1 to 6 -->
                <?php
                for ($i = 1; $i <= 6; $i++) {
                    echo "<option value='$i'>$i</option>";
                }
                ?>
            </select>


            <button type="submit">Add Result</button>
        </form>

        <!-- Add a form to delete exam results -->
        <form action="test/delete_result.php" method="post">
            <label>Enter Result ID:</label>
            <select name="result_id" required>
                <!-- Populate with existing exam result IDs -->
                <?php
                $sql_results = "SELECT id FROM exam_results";
                $result_results = $conn->query($sql_results);

                if ($result_results->num_rows > 0) {
                    while ($row_results = $result_results->fetch_assoc()) {
                        echo "<option value='{$row_results['id']}'>{$row_results['id']}</option>";
                    }
                }
                ?>
            </select>

            <button type="submit" name="delete">Delete Result</button>
        </form>

        <!-- Add a form to display exam results for a specific semester -->
        <form action="test/display_results.php" method="post">
        <label for="semester">Display Test Result For Semester:</label>
            <select id="semester" name="display_semester" required>
                <!-- Options from 1 to 6 -->
                <?php
                for ($i = 1; $i <= 6; $i++) {
                    echo "<option value='$i'>$i</option>";
                }
                ?>
            </select>

            <button type="submit">Display Results</button>
        </form>
        
        <!-- Display exam results based on the selected semester -->
        <?php
        // Display exam results if form is submitted
        if (isset($_POST['display_semester'])) {
            $display_semester = $_POST['display_semester'];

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
        ?>

    </div>
</body>
</html>
