<?php
session_start();

$error = '';
$username = ''; // Initialize the variable

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Replace with your actual admin credentials
    $adminUsername = 'admin';
    $adminPasswordHash = password_hash('123', PASSWORD_DEFAULT);

    if ($username === $adminUsername && password_verify($password, $adminPasswordHash)) {
        // Admin credentials are correct
        $_SESSION['username'] = $username;
        header('Location:/myproject/ad_dashboard/admin_dashboard.php');  // Redirect to admin_dashboard.php
        exit();
    } else {
        // Incorrect password
        echo '<script>alert("Incorrect Credentials");</script>';
        echo '<script>window.location.href = "admin_login.html";</script>';
        exit();
    }
}
?>

<!-- Add your HTML form here, and you can use the $username variable if needed -->
