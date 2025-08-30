
<?php
session_start();
if (!isset($_SESSION['id'])) {
  header("Location: user-login.php");
  exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>User Dashboard</title></head>
<body>
  <h2>Welcome, <?php echo $_SESSION['name']; ?>!</h2>
  <p>You have successfully logged in using OTP.</p>
</body>
</html>
