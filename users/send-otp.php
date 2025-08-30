<?php
session_start();
include("includes/config.php"); // ✅ Correct path

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';
require '../PHPMailer/Exception.php';

// ✅ Get email from GET method (URL like ?email=xyz@gmail.com)
$email = $_GET['email'] ?? '';

if (empty($email)) {
    echo "Email not received. Please try again.";
    exit;
}

// ✅ Generate OTP
$otp = rand(100000, 999999);
$_SESSION['otp'] = $otp;
$_SESSION['email'] = $email;

// ✅ Check if user exists in DB (optional)
$result = mysqli_query($con, "SELECT * FROM users WHERE userEmail = '$email'");
if (mysqli_num_rows($result) == 0) {
    // Instead of error, allow OTP sending for new users
    // echo "Email not found in users table.";
    // exit;
}

// ✅ Send OTP using PHPMailer
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->SMTPDebug = 2; // Enable verbose debug output
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'geethasri3399@gmail.com';      // ✅ your Gmail
    $mail->Password   = 'hykllpiyzxuliqra';        // ✅ your 16-digit App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('geethasri3399@gmail.com', 'Complaint System');
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = "OTP Verification";
    $mail->Body    = "Dear user,<br><br>Your OTP is: <b>$otp</b><br><br>Use this to verify your account.";

    $mail->send();
    echo "✅ OTP sent to <b>$email</b>. Please check your inbox.";
} catch (Exception $e) {
    echo "❌ Email not sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
