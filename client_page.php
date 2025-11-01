<?php
session_start();
$conn = new mysqli("localhost", "root", "", "aictelab");

if (!isset($_SESSION['client_email'])) {
    die("Access denied. Please log in.");
}

$email = $_SESSION['client_email'];

// Check if client is approved
$stmt = $conn->prepare("SELECT approved FROM company_info WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($approved);
$stmt->fetch();
$stmt->close();

if ($approved != 1) {
    die("Your account is not approved yet. Please wait for admin approval.");
}
else{
     include 'send_email.php';
}

// If approved, show client page content:
?>

<h1>Welcome, approved client!</h1>
<p>This is your protected page.</p>
