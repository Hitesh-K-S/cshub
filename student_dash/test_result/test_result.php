<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Results</title>
    <link rel="stylesheet" href="../stu_styles.css">

    <style>

        
h2 {
color: white;
margin-bottom: 15px;
}
h3 {
color: white;
margin-bottom: 15px;
}
label{
    
   
    color: white;
}



table {
width: 100%;
border-collapse: collapse;
margin-top: 10px;
}

table, th, td {
border: 2px solid #ddd;
}

th, td {
padding: 10px;
text-align: left;
}
td{
    color: white;
    font-size: 140%;
}

th {
background-color: lightblue;
color: black;
}

p {
margin-top: 10px;
}

form {
margin-top: 20px;
}



select, button {
padding: .5%;
margin: 5px;
border: 1px solid #ddd;
border-radius: 5px;
}

button {
background-color: white;
color: black;
cursor: pointer;
transition: background-color 0.3s ease;
}

button:hover {
background-color: lightblue;
}
        </style>
</head>
<body>

    <div class="container">
    <h2>Test Results:</h2>
        <?php
        // Include the database connection file
        include '../db_connection.php';

        // Check if the user is not logged in, redirect them to the login page
        if (!isset($_SESSION['rollNo'])) {
            header("Location: /myproject/login/login.html");
            exit();
        }

        $rollNo = $_SESSION['rollNo'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // If the form is submitted, get the selected semester
            $selectedSemester = $_POST['semester'];

            // Function to fetch and display exam results for the selected semester
            function viewExamResults($rollNo, $conn, $selectedSemester) {
                $sql = "SELECT * FROM exam_results WHERE roll_no = ? AND semester = ? ORDER BY subject";

                // Use prepared statement to prevent SQL injection
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ii", $rollNo, $selectedSemester);
                $stmt->execute();

                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    echo "<h3>Your Exam Results for Semester $selectedSemester</h3>";
                    echo "<table>
                            <tr>
                                <th>Subject</th>
                                <th>Marks</th>
                            </tr>";

                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['subject']}</td>
                                <td>{$row['marks']}</td>
                              </tr>";
                    }

                    echo "</table>";
                } else {
                    echo "<p>No exam results found for Semester $selectedSemester.</p>";
                }

                $stmt->close();
            }

            // Display exam results for the selected semester
            viewExamResults($rollNo, $conn, $selectedSemester);
        }
        ?>

        <!-- Form to select semester -->
        <form method="post" action="student_dashboard.php?page=test_result">
            <label for="semester">Select Semester:</label>
            <select id="semester" name="semester">
                <?php
                // Generate options for semesters
                for ($i = 1; $i <= 6; $i++) {
                    echo "<option value='$i'>$i</option>";
                }
                ?>
            </select>
            <button type="submit">View Results</button>
        </form>

    </div>

</body>
</html>
