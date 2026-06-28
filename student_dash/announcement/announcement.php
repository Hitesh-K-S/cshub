<?php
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
    <title>Announcements</title>
    <link rel="stylesheet" href="stu_styles.css">
    <style>
/* Announcements Styles */
.announcements-list {
    list-style: none;
    padding: 0;
}

.announcements-list li {
    margin-bottom: 20px;
    padding: 15px;
    border-radius: 8px;
    background-color: #fff;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.announcements-list li:hover {
    transform: translateY(-5px);
}

.announcement-content {
    color: #333;
    font-weight: bold;
    
}

.posted-date {
    color: #888;
}

        h2 {
    color: white;
}
    </style>
</head>
<body>

   

    <div class="container">
    <h2>Announcements</h2>
        <?php
            // Include your database connection file directly
            include '/xampp/htdocs/myproject/db_connection.php';

            // Function to fetch and display announcements
            function viewAnnouncements($conn) {
                $sql = "SELECT * FROM announcements ORDER BY date DESC";
                
                // Use prepared statement to prevent SQL injection
                $stmt = $conn->prepare($sql);
                $stmt->execute();

                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    echo "<ul class='announcements-list'>";

                    while ($row = $result->fetch_assoc()) {
                        echo "<li>{$row['content']} (Posted on {$row['date']})</li>";
                    }

                    echo "</ul>";
                } else {
                    echo "<p>No announcements available.</p>";
                }

                $stmt->close();
            }

            // Display announcements
            viewAnnouncements($conn);

            // Close the database connection
            $conn->close();
        ?>
    </div>

</body>
</html>
