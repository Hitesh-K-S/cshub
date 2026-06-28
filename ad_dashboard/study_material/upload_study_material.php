<?php
// Include database connection file
include '/xampp/htdocs/myproject/db_connection.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize inputs
    $material_name = isset($_POST['title']) ? trim($_POST['title']) : '';
    
    // Check if the file is uploaded successfully
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        // Define the target directory for uploads (outside of web root)
        $targetDirectory = 'C:/xampp/uploads/';
        
        // Generate a unique filename
        $targetFile = $targetDirectory . uniqid() . '_' . basename($_FILES["file"]["name"]);

        // Check if the file type is allowed
        $allowedFileTypes = array('pdf', 'doc', 'docx','txt','png','jpg');
        $fileExtension = pathinfo($targetFile, PATHINFO_EXTENSION);

        if (in_array(strtolower($fileExtension), $allowedFileTypes)) {
            // Move the uploaded file to the target directory
            move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile);

            // Insert study material details into the database
            $uploadDate = date("Y-m-d");
            $sql = "INSERT INTO study_materials (title, file_path, upload_date) 
                    VALUES ('$material_name', '$targetFile', '$uploadDate')";

            if ($conn->query($sql) === TRUE) {
                echo "Study material uploaded successfully.";

                 // Redirect back to study_material.php
    header("Location:/myproject/ad_dashboard/admin_dashboard.php?page=study_material");
    exit(); // Ensure that no other content is sent

            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "Invalid file type. Allowed types: " . implode(', ', $allowedFileTypes);
        }
    } else {
        echo "Error uploading file.";
    }
}

// Close the database connection
$conn->close();
?>