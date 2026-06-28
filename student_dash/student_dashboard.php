<?php
    session_start();
    if (isset($_SESSION['rollNo'])) {
        $rollNo = $_SESSION['rollNo'];
    }else{
        header('Location:/myproject/login/login.html');
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="stu_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
   <style>
    
.student-card {
    max-width: 250px;
    margin: 20px auto; /* Adjust margin to your preference */
    padding: 20px;
    border: 3px solid white;
    border-radius: 8px;
    box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
    text-align: center;
    background-color: teal;
}

.student-card i{
    font-size: 80px;
    margin-bottom: 10px;
    color: white;

}
.name {
  font-size: 24px;
  font-weight: bold;
  margin-bottom: 20px;
  color: #ffffff;
}

.details {
  text-align: left;
  margin-bottom: 10px;
}

.details p {
  margin: 5px 0;
  color: #ffffff;
  margin-bottom: 5px;
}
.label {
    font-size: 18px; /* Adjust the font size as needed */
}


.footer {
  margin-top: 20px;
  font-size: 14px;
  color: #ffffff;
}

    </style>
</head>
<body>

    <header>
        <h1>Student Dashboard</h1>
    </header>

    <div class="container">
        <nav style="text-align:center;">
            <ul class="menu">
                <li><a href="student_dashboard.php?page=attendance">Attendance</a></li>
                <li><a href="student_dashboard.php?page=test_result">Test Results</a></li>
                <li><a href="student_dashboard.php?page=study_materials">Study Materials</a></li>
                <li><a href="student_dashboard.php?page=announcements">Announcements</a></li>
                <!-- Add more links as needed -->
                <!-- Add Logout and Home Icons -->
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i></a></li>
                <li><a href="student_dashboard.php"><i class="fas fa-home"></i></a></li>
            </ul>
        </nav>
        <hr color="white" size="2px">

        <?php
        // Display  only when on the student dashboard
        if (!isset($_GET['page']) || $_GET['page'] == 'student_dashboard') {
            include '/xampp/htdocs/myproject/db_connection.php';
            $query = "SELECT * FROM student_info WHERE roll_no = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("s", $rollNo);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $studentInfo = $result->fetch_assoc();

        ?>
            <div class="student-card">
                <i class="bx bxs-user-rectangle"></i>
                <div class="name"><?php echo ucwords($studentInfo['first_name'] . ' ' . $studentInfo['last_name']); ?></div>
                <div class="details">
                    <p><span class="label">Roll No:</span><?php echo $studentInfo['roll_no']; ?></p>
                    <p><span class="label">Mobile:</span> <?php echo $studentInfo['mobile_number']; ?></p>
                    <p><span class="label">Email: </span><?php echo $studentInfo['email']; ?></p>
                    <p><span class="label">Address: </span><?php echo $studentInfo['address']; ?></p>
                    <!-- You can display additional fields as needed -->
                </div>
                <div class="footer">------------------</div>
            </div>
        <?php
            } else {
                // Handle the case where no information is found for the student
                echo '<h2>Welcome, Student!</h2>'; // You can customize this as needed
            }

            $stmt->close();
            $conn->close();
        }
        ?>

        <?php
        if (isset($_GET['page'])) {
            $page = $_GET['page'];

            switch ($page) {
                case 'attendance':
                    include("./attendance/$page.php");
                    break;
                case 'test_result':
                    include("./test_result/test_result.php");
                    break;
                case 'study_materials':
                    include("./material/study_materials.php");
                    break;
                case 'announcements':
                    include("./announcement/announcement.php");
                    break;
                default:
                    echo "Invalid page specified: $page";
            }
        }
        ?>
       
    </div>

</body>
</html>
