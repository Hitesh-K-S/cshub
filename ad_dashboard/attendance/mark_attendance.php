<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        /* Hide the radio buttons */
        .radio-input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        /* Style the labels for "Present" and "Absent" */
        .attendance-label {
            display: inline-block;
            padding: 5px 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            cursor: pointer;
        }

        .attendance-label:hover {
            background-color: #f0f0f0;
        }

        /* Style the labels when radio button is checked */
        .radio-input:checked + .attendance-label {
            background-color: green;
            color: white;
        }

        /* Style for Absent option */
        .radio-absent:checked + .attendance-label-absent {
            background-color: red;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Mark Attendance</h2>

        <form action="attendance/process_mark_attendance.php" method="post">
            <label for="date">Date:</label>
            <input type="date" id="date" name="date" required>

            <!-- Fetch student data from the database and display in a table -->
            <table>
                <thead>
                    <tr>
                        <th>Roll No</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Attendance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php   
                        include '/xampp/htdocs/myproject/db_connection.php';

                        $sql = "SELECT roll_no, first_name, last_name FROM student_info";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                        <td>{$row['roll_no']}</td>
                                        <td>{$row['first_name']}</td>
                                        <td>{$row['last_name']}</td>
                                        <td>
                                            <input type='radio' id='present{$row['roll_no']}' class='radio-input' name='status[{$row['roll_no']}]' value='present'>
                                            <label for='present{$row['roll_no']}' class='attendance-label'>Present</label>

                                            <input type='radio' id='absent{$row['roll_no']}' class='radio-input radio-absent' name='status[{$row['roll_no']}]' value='absent'>
                                            <label for='absent{$row['roll_no']}' class='attendance-label attendance-label-absent'>Absent</label>
                                        </td>
                                    </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No students found</td></tr>";
                        }

                        $conn->close();
                    ?>
                </tbody>
            </table>

            <button type="submit">Mark Attendance</button>
        </form>
    </div>
</body>
</html>
