<?php
// Include database connection file
include '/xampp/htdocs/myproject/db_connection.php';

// Check if the file ID is provided in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch file details from the database
    $sql = "SELECT * FROM study_materials WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        // Set the appropriate headers for file download
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($row['file_path']) . '"');

        // Read the file and output it to the browser
        readfile('C:/xampp/uploads/' . $row['file_path']);

        // Exit to prevent further output
        exit();
    }
}

// Close the database connection
$stmt->close();
$conn->close();
?>
