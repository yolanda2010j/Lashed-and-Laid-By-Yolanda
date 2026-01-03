<?php
session_start();

// Hardcoded admin credentials (replace with database for production)
$admin_user = "admin";
$admin_pass = "admin123";

$error = "";

// Check login when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === $admin_user && $password === $admin_pass) {
        // Credentials correct → create session
        $_SESSION['admin_logged_in'] = true;
        // Redirect to admin dashboard
        header("Location: admin.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

