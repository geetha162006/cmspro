
<?php
session_start();
include("../config.php");

$user_otp = $_POST['otp'];

if ($_SESSION['otp'] == $user_otp) {
  $email = $_SESSION['email'];
  $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
  $row = mysqli_fetch_assoc($result);

  $_SESSION['id'] = $row['id'];
  $_SESSION['name'] = $row['fullName'];
  unset($_SESSION['otp']);

  header("Location: user-dashboard.php");
} else {
  echo "Invalid OTP. <a href='verify-otp.php'>Try again</a>";
}
?>
