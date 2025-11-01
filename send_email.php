<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

// Create instance of PHPMailer
$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';       // SMTP server
    $mail->SMTPAuth   = true;
    $mail->Username   = 'atridatta.cse@gmail.com'; // Your Gmail
    $mail->Password   = 'lln@2498';    // Gmail App Password
    $mail->SMTPSecure = 'tls';                  // Encryption
    $mail->Port       = 587;

    // Recipients
    $mail->setFrom('atridatta.cse@gmail.com', 'Admin');
    $mail->addAddress('atridatta9.lanka@gmail.com', 'Client Name');

    // Email content
    $mail->isHTML(true);
    $mail->Subject = 'Your Registration Has Been Approved';
    $mail->Body    = 'Hi, your registration has been approved. You may now log in.';
    $mail->AltBody = 'Hi, your registration has been approved.';

    $mail->send();
    echo 'Message sent successfully';

} catch (Exception $e) {
    echo "Message failed. Error: {$mail->ErrorInfo}";
}
