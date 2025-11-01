<?php
session_start();

// You should store these securely in a database
$admin_username = "eee";
$admin_password = "vasavi#2001"; // Use password_hash() in production

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin-dashboard.php');
        exit();
    } else {
        $_SESSION['error'] = "Invalid username or password";
        header('Location: admin-login.php');
        exit();
    }
}
?>