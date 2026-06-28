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
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="./adm_style.css">
    <!-- Add Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">


  
</head>
<body>
    <header>
        <h1>Admin Dashboard</h1>
    </header>

    <div class="container">
        <h2>Welcome, Admin!</h2>
        <nav style="text-align: center;">
            <ul class="menu">
                <li class="dropdown">
                    <a href="#">Attendance</a>
                    <ul class="dropdown-content">
                        <li><a href="admin_dashboard.php?page=mark_attendance">Mark Attendance</a></li>
                        <li><a href="admin_dashboard.php?page=view_attendance">View Attendance</a></li>
                    </ul>
                </li>
                <li><a href="admin_dashboard.php?page=study_material">Study Material</a></li>
                <li><a href="admin_dashboard.php?page=test_result">Test Results</a></li>
                <li><a href="admin_dashboard.php?page=announcements">Announcements</a></li>

                <!-- Add Logout and Home Icons -->
                <li><a href="logout.php" title="Logout"><i class="fas fa-sign-out-alt" ></i></a></li>
                <li><a href="admin_dashboard.php" title="Home"><i class="fas fa-home" ></i></a></li>
            </ul>
        </nav>
<hr color="gray" size="4px">
        <?php
            if (isset($_GET['page'])) {
                $page = $_GET['page'];
                
                switch ($page) {
                    case 'mark_attendance':
                    case 'view_attendance':
                        include("./attendance/$page.php");
                        break;
                    case 'process_mark_attendance':
                        include("./attendance/process_mark_attendance.php");
                        break;
                    case 'study_material': 
                        include("./study_material/study_material.php");
                        break;
                    case 'test_result': 
                        include("./test/test_result.php");
                        break;
                    case 'announcements':
                        include("./announcement/announcements.php");
                        break;
                    default:
                        echo "Invalid page specified: $page";
                }
            }
        ?>


<?php
        // Display student list only when on the admin dashboard
        if (!isset($_GET['page']) || $_GET['page'] == 'admin_dashboard') {
            include '/xampp/htdocs/myproject/db_connection.php';

            // Pagination
            $limit = 10; // Number of students per page
            $currentPage = isset($_GET['currentPage']) ? $_GET['currentPage'] : 1;
            $offset = ($currentPage - 1) * $limit;

            $sql = "SELECT roll_no, first_name, last_name FROM student_info LIMIT $offset, $limit";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<table>
                        <thead>
                            <tr>
                                <th>Roll No</th>
                                <th>Full Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>";

                while ($row = $result->fetch_assoc()) {
                    $fullName = $row['first_name'] . ' ' . $row['last_name'];
                    echo "<tr>
                            <td>{$row['roll_no']}</td>
                            <td>$fullName</td>
                            <td>
                                <form action='delete_student.php' method='post'>
                                    <input type='hidden' name='roll_no' value='{$row['roll_no']}'>
                                    <button type='submit'>Delete</button>
                                </form>
                            </td>
                        </tr>";
                }

                echo "</tbody></table>";

                // Pagination links
                $sql = "SELECT COUNT(*) AS total FROM student_info";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();
                $totalPages = ceil($row['total'] / $limit);

                echo "<div class='pagination'>";
                if ($currentPage > 1) {
                    echo "<a href='admin_dashboard.php?currentPage=".($currentPage - 1)."'><</a>";
                }
                for ($i = 1; $i <= $totalPages; $i++) {
                    if ($i == $currentPage) {
                        echo "<span class='current'>$i</span>";
                    } else {
                        echo "<a href='admin_dashboard.php?currentPage=$i'>$i</a>";
                    }
                }
                if ($currentPage < $totalPages) {
                    echo "<a href='admin_dashboard.php?currentPage=".($currentPage + 1)."'>></a>";
                }
                echo "</div>";
            } else {
                echo "<p>No students found</p>";
            }

            $conn->close();
        }
    ?>
    </div>
</body>
</html>