<?php
include '/xampp/htdocs/myproject/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    // Check if any materials are selected for deletion
    if (isset($_POST['delete_materials']) && is_array($_POST['delete_materials'])) {
        foreach ($_POST['delete_materials'] as $material_id) {
            // Perform deletion for each selected material
            $sql = "DELETE FROM study_materials WHERE id = '$material_id'";
            $conn->query($sql);
            // You may want to add error handling here
        }

        // Redirect back to study_material.php
        header("Location: /myproject/ad_dashboard/admin_dashboard.php?page=study_material");
        exit();
    } else {
        echo "No materials selected for deletion.";
    }
}

// Close the database connection
$conn->close();
?>