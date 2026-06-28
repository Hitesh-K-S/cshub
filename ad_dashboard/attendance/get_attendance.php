<?php
// Include database connection file
include '/xampp/htdocs/myproject/db_connection.php';

// Function to fetch and display individual attendance
function viewIndividualAttendance($roll_No, $start_date, $end_date, $conn) {
    // Validate input values
    $roll_No = intval($roll_No);  // Ensure $roll_no is an integer

    // Use prepared statement to prevent SQL injection
    $sql = "SELECT * FROM attendance 
            WHERE roll_no = ? 
            AND date BETWEEN ? AND ?";
    
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Bind parameters
        $stmt->bind_param("iss", $roll_No, $start_date, $end_date);

        // Execute the statement
        $stmt->execute();

        // Get result set
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<h3>Individual Attendance for Roll No: $roll_No</h3>";
            echo "<table>
                    <tr>
                        <th>Date</th>
                        <th>Attended</th>
                    </tr>";

            while ($row = $result->fetch_assoc()) {
                 // Format date as dd/mm/yyyy
                 $formatted_date = date("d/m/Y", strtotime($row['date']));
                 echo "<tr>
                         <td>{$formatted_date}</td>
                         <td>{$row['attended']}</td>
                       </tr>";
            }

            echo "</table>";
        } else {
            echo "<p>No attendance records found for Roll No: $roll_No within the specified date range.</p>";
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Error in prepared statement: " . $conn->error;
    }
}

// Function to fetch and display entire class attendance
function viewEntireClassAttendance($class_start_date, $class_end_date, $conn) {
    // Use prepared statement to prevent SQL injection
    $sql = "SELECT * FROM attendance 
            WHERE date BETWEEN ? AND ?
            ORDER BY roll_no";
    
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Bind parameters
        $stmt->bind_param("ss", $class_start_date, $class_end_date);

        // Execute the statement
        $stmt->execute();

        // Get result set
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<h3>Entire Class Attendance</h3>";
            echo "<table>
                    <tr>
                        <th>Roll No</th>
                        <th>Date</th>
                        <th>Attended</th>
                    </tr>";

            while ($row = $result->fetch_assoc()) {
                // Format date as dd/mm/yyyy
                $formatted_date = date("d/m/Y", strtotime($row['date']));
                echo "<tr>
                        <td>{$row['roll_no']}</td>
                        <td>{$formatted_date}</td>
                        <td>{$row['attended']}</td>
                      </tr>";
            }

            echo "</table>";
        } else {
            echo "<p>No attendance records found for the entire class within the specified date range.</p>";
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Error in prepared statement: " . $conn->error;
    }
}

// Process the form submissions and display attendance information
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['roll_No']) && isset($_POST['start_date']) && isset($_POST['end_date'])) {
        $roll_no = $_POST['roll_No'];
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
        viewIndividualAttendance($roll_no, $start_date, $end_date, $conn);
    }

    if (isset($_POST['class_start_date']) && isset($_POST['class_end_date'])) {
        $class_start_date = $_POST['class_start_date'];
        $class_end_date = $_POST['class_end_date'];
        viewEntireClassAttendance($class_start_date, $class_end_date, $conn);
    }
}

// Close the database connection
$conn->close();
?>
