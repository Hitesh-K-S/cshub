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
    <title>Study Material</title>
    <!-- Add any additional styles or scripts if needed -->
    <style>
        .study-container {
            max-width: 800px;
            margin: 50px auto;
            background-color: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            margin-bottom: 10px;
        }

        form {
            margin-top: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="file"] {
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
    </style>
</head>
<body>
    <div class="study-container">
        <h2>Study Material</h2>

        

        <!-- Add a form to upload new study materials -->
        <form action="/myproject/ad_dashboard/study_material/upload_study_material.php" method="post" enctype="multipart/form-data">
            <label for="title">Material Title:</label>
            <input type="text" id="title" name="title" required>

            <label for="file">Upload File:</label>
            <input type="file" id="file" name="file" accept=".pdf, .doc, .docx, .txt, .png, .jpg" required>

            <button type="submit">Upload</button>
        </form>

        <!-- Form for deleting selected study materials -->
        <form action="/myproject/ad_dashboard/study_material/delete_study_material.php" method="post">
           
            <ul>
               <!-- Display a list of existing study materials -->
        <?php
        // Include database connection file
        include '/xampp/htdocs/myproject/db_connection.php';

        // Fetch and display study materials from the database
        $sql = "SELECT * FROM study_materials";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<ul>";
            // Fetch results into an array
            $materialsArray = $result->fetch_all(MYSQLI_ASSOC);
            foreach ($materialsArray as $row) {
                echo "<li><input type='checkbox' name='delete_materials[]' value='{$row['id']}' /> {$row['title']} - <a href='/myproject/ad_dashboard/study_material/download.php?id={$row['id']}'>Download</a></li>";
            }
            echo "</ul>";
        } else {
            echo "<p>No study materials available.</p>";
        }

        // Close the database connection
        $conn->close();
        ?>
            </ul>

            <button type="submit" name="delete">Delete Selected</button>
        </form>
    </div>
</body>
</html>