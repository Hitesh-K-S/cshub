

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance</title>
    <style>
       

label{
    color: #ddd;
}


h2 {
    color: white;
    margin-bottom: 20px;
}

h3 {
    color: white;
    margin-bottom: 20px;
}

.month-year-selector {
    text-align: center;
    margin-bottom: 20px;
}

select, input {
    padding: 8px;
    margin: 0 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    width: 120px;
}

input:hover{
    background-color: lightblue;
}

.date-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 10px;
    text-align: center;
}
.day-label-container {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 10px;
    text-align: center;
    margin-bottom: 10px;
}

.day-label {
    font-weight: bold;
    color: gold;
    width: 40px;
}

.date-item {
    position: relative;
    width: 40px;
    height: 40px;
    line-height: 40px;
    border: 2px solid #001b43;
    border-radius: 50%;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s ease;
}



.present {
    background-color: #4CAF50;
    color: white;
}

.absent {
    background-color: red;
    color: white;
}

.white {
    background-color: #fff;
    color: #333;
    border: 2px solid #001b43;
}

.sunday {
    background-color: #FFD700; /* Different color for Sundays */
}

.total-counts {
    margin-top: 20px;
    margin-left: 0px;
}

.total-counts p {
    margin: 5px 0;
    font-weight: bold;
    color: white;
}

</style>

</head>
<body>

    <div class="container">
        <h2>Attendance</h2>
        <?php
            include '../db_connection.php';
            // Check if the user is not logged in, redirect them to the login page
        if (!isset($_SESSION['rollNo'])) {
            header("Location: /myproject/login/login.html");
            exit();
        }

            $rollNo = $_SESSION['rollNo'];

            function viewIndividualAttendance($rollNo, $conn, $selectedMonth, $selectedYear) {
                $sql = "SELECT * FROM attendance WHERE roll_no = ? 
                        AND MONTH(date) = ? AND YEAR(date) = ?
                        ORDER BY date DESC";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iis", $rollNo, $selectedMonth, $selectedYear);
                $stmt->execute();

                $result = $stmt->get_result();

                $attendanceData = [];

                while ($row = $result->fetch_assoc()) {
                    $date = $row['date'];
                    $attended = $row['attended'];

                    $attendanceData[$date] = $attended;
                }

                return $attendanceData;
            }

            $selectedMonth = $_POST['month'] ?? date('m');
            $selectedYear = $_POST['year'] ?? date('Y');

            echo "<form method='post' class='month-year-selector'>";
            echo "<label for='month'>Select Month: </label>";
            echo "<select name='month' id='month'>";
            for ($m = 1; $m <= 12; ++$m) {
                $month = date('F', mktime(0, 0, 0, $m, 1));
                $selected = ($m == $selectedMonth) ? 'selected' : '';
                echo "<option value='$m' $selected>$month</option>";
            }
            echo "</select>";

            echo "<label for='year'>Select Year: </label>";
            echo "<select name='year' id='year'>";
            $currentYear = date('Y');
            for ($y = $currentYear; $y >= $currentYear - 5; --$y) {
                $selected = ($y == $selectedYear) ? 'selected' : '';
                echo "<option value='$y' $selected>$y</option>";
            }
            echo "</select>";

            echo "<input type='submit' value='View Attendance'>";
            echo "</form>";

            $attendanceData = viewIndividualAttendance($rollNo, $conn, $selectedMonth, $selectedYear);

            echo "<h3>Monthly Attendance for " . date('F Y', strtotime("$selectedYear-$selectedMonth-01")) . "</h3>";

            echo "<div class='date-grid'>";
            
            // Display days of the week
            $daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            foreach ($daysOfWeek as $day) {
                echo "<div class='day-label'>$day</div>";
            }

            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $selectedMonth, $selectedYear);
            
            // Get the day of the week for the 1st day of the month
            $firstDayOfWeek = date('w', strtotime("$selectedYear-$selectedMonth-01"));
            
            // Output blank cells for days before the 1st day of the month
            for ($i = 0; $i < $firstDayOfWeek; $i++) {
                echo "<div class='date-item'></div>";
            }

            // Output the days of the month
            $totalPresent = 0;
            $totalAbsent = 0;

            for ($day = 1; $day <= $daysInMonth; $day++) {
                $date = sprintf("%04d-%02d-%02d", $selectedYear, $selectedMonth, $day);
                $attended = $attendanceData[$date] ?? null;

                $class = ($attended === 1) ? 'present' : (($attended === 0) ? 'absent' : 'white');
                
                // Apply a different class for Sundays
                if (date('w', strtotime($date)) == 0) {
                    $class .= ' sunday';
                }

                echo "<div class='date-item $class' title='$date'>$day</div>";

                // Update total counts
                if ($attended === 1) {
                    $totalPresent++;
                } elseif ($attended === 0) {
                    $totalAbsent++;
                }
            }

            echo "</div>";

            // Display total counts
            echo "<div class='total-counts'>";
            echo "<p>Total Present: <span class='present-count'>$totalPresent days</span></p>";
            echo "<p>Total Absent: <span class='absent-count'>$totalAbsent days</span></p>";
            echo "</div>";

            $conn->close();
        ?>
    </div>

</body>
</html>
