
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Materials</title>
    <link rel="stylesheet" href="stu_styles.css">
    <style>
      



.study-materials-list {
    list-style: none;
    padding: 0;
}

.study-materials-list li {
    margin-bottom: 15px;
}

.material-title {
    color: white;
}

.download-link {
    color: gold;
    text-decoration: none;
    margin-left: 10px;
    border-bottom: 1px dashed white;
    transition: color 0.3s ease, border-bottom 0.3s ease;
}
@keyframes blink {
        0% { opacity: 1; }
        50% { opacity: 0; }
        100% { opacity: 1; }
    }

    .download-link {
        animation: blink 1s infinite;
    }
    .download-link:hover {
        animation-play-state:paused;
    }

h2 {
    color: white;
}


</style>
</head>
<body>

    

    <div class="container">
    <h2>Study Matrials</h2>
        <?php
        // Include your database connection file directly
        include '../db_connection.php';
        // Check if the user is not logged in, redirect them to the login page
        if (!isset($_SESSION['rollNo'])) {
            header("Location: /myproject/login/login.html");
            exit();
        }

       // Function to fetch and display study materials
function viewStudyMaterials($conn) {
    $sql = "SELECT * FROM study_materials ORDER BY upload_date DESC";
    
    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<ul class='study-materials-list'>";

        while ($row = $result->fetch_assoc()) {
            echo "<li>
                    <span class='material-title'>{$row['title']}</span>
                    <a class='download-link' href='./material/download.php?id={$row['id']}'>Download</a>
                  </li>";
        }

        echo "</ul>";
    } else {
        echo "<p>No study materials available.</p>";
    }

    $stmt->close();
}
?>
<?php viewStudyMaterials($conn); ?>
    </div>

  

</body>
</html>
