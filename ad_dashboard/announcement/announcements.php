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
    <title>Manage Announcements</title>
    <link rel="stylesheet" href="../adm_style.css">
    <style>
        /* Add some custom styles for layout */
        form {
            margin-bottom: 20px;
        }

        textarea {
            width: 100%;
            height: 150px; /* Set the height as needed */
        }
    </style>
</head>
<body>
    <?php
    // Include database connection file
    include '/xampp/htdocs/myproject/db_connection.php';

    // Logic for deleting announcements
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
        handleDeleteAnnouncements($conn);
    }

    // Logic for adding announcements
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {
        handleAddAnnouncement($conn);
    }

    // Display announcements table
    displayAnnouncementsTable($conn);

    // Close the database connection
    $conn->close();
    ?>

    <h2>Add Announcement</h2>

    <!-- Display form for adding announcements -->
    <?php displayAddAnnouncementForm(); ?>
</body>
</html>

<?php
// Function to handle the deletion of announcements
function handleDeleteAnnouncements($conn) {
    $idsToDelete = isset($_POST['announcement_ids']) ? $_POST['announcement_ids'] : [];

    if (!empty($idsToDelete)) {
        $idsToDelete = implode(",", $idsToDelete);

        // Perform deletion of selected announcements
        $sqlDelete = "DELETE FROM announcements WHERE id IN ($idsToDelete)";
        if ($conn->query($sqlDelete) === TRUE) {
            echo "Selected announcements deleted successfully.";
        } else {
            echo "Error deleting announcements: " . $conn->error;
        }
    }
}

// Function to handle the addition of new announcements
function handleAddAnnouncement($conn) {
    $content = $_POST['content'];

    // Insert new announcement into the database with the current date
    $sqlAdd = "INSERT INTO announcements (content, date) VALUES ('$content', CURDATE())";

    if ($conn->query($sqlAdd) === TRUE) {
        echo "Announcement added successfully.";
    } else {
        echo "Error adding announcement: " . $conn->error;
    }
}

// Function to display the announcements table
function displayAnnouncementsTable($conn) {
    // Retrieve announcements from the database
    $sqlRetrieve = "SELECT * FROM announcements";
    $result = $conn->query($sqlRetrieve);

    if ($result->num_rows > 0) {
        echo "<form method='post' action=''>";
        echo "<table>";
        echo "<tr><th>ID</th><th>Content</th><th>Date</th><th>Delete</th></tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['content']}</td>";
            echo "<td>{$row['date']}</td>";
            echo "<td><input type='checkbox' name='announcement_ids[]' value='{$row['id']}'></td>";
            echo "</tr>";
        }

        echo "</table>";
        echo "<button type='submit' name='delete'>Delete Selected Announcements</button>";
        echo "</form>";
    } else {
        echo "<p>No announcements available.</p>";
    }
}

// Function to display the form for adding announcements
function displayAddAnnouncementForm() {
    echo "<form method='post' action=''>";
    echo "<label for='content'>Announcement Content:</label>";
    echo "<textarea id='content' name='content' required></textarea>";
    echo "<button type='submit' name='add'>Add Announcement</button>";
    echo "</form>";
}
?>
