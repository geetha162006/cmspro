<?php
include('includes/config.php');
error_reporting(0);
session_start();

if (isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $entered_otp = $_POST['otp'];
    $password = md5($_POST['password']);
    $contactno = $_POST['contactno'];
    $status = 1;

    if ($_SESSION['otp'] == $entered_otp && $_SESSION['email'] == $email) {
        $check = mysqli_query($con, "SELECT * FROM users WHERE userEmail = '$email'");
        if (mysqli_num_rows($check) == 0) {
            $query = mysqli_query($con, "INSERT INTO users(fullName,userEmail,password,contactNo,status) 
                VALUES('$fullname','$email','$password','$contactno','$status')");
            $msg = "Registration successful. Now you can login!";
            unset($_SESSION['otp']);
        } else {
            $msg = "Email already exists.";
        }
    } else {
        $msg = "Invalid OTP. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration with OTP</title>
    <link rel="stylesheet" href="assets/css/bootstrap.css">
    <link rel="stylesheet" href="assets/font-awesome/css/font-awesome.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/style-responsive.css">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .register-form {
            margin-top: 40px;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .success-message {
            color: green;
            text-align: center;
        }
        .error-message {
            color: red;
            text-align: center;
        }
    </style>

    <script src="assets/js/jquery.js"></script>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-md-offset-3 register-form">
                <h3 class="text-center">User Registration</h3>
                <hr>

                <?php if ($msg): ?>
                    <p class="<?= (strpos($msg, 'success') !== false) ? 'success-message' : 'error-message' ?>">
                        <?= htmlentities($msg); ?>
                    </p>
                <?php endif; ?>

                <form method="post">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" class="form-control" name="fullname" placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group">
                        <label>Email ID</label>
                        <input type="email" class="form-control" id="email" name="email" onBlur="userAvailability()" placeholder="Enter email" required>
                        <span id="user-availability-status1" style="font-size:12px; color: red; display:block; margin-bottom: 10px;"></span>
                        <a href="#" id="sendOtpBtn" class="btn btn-sm btn-info btn-block">Send OTP</a>
                    </div>

                    <div class="form-group" id="otpBlock" style="display: none;">
                        <label>Enter OTP</label>
                        <input type="text" class="form-control" name="otp" placeholder="Enter OTP received" required>
                    </div>

                    <div class="form-group">
                        <label>Create Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                    </div>

                    <div class="form-group">
                        <label>Contact No.</label>
                        <input type="text" class="form-control" name="contactno" maxlength="10" placeholder="Enter contact number" required>
                    </div>

                    <button type="submit" name="submit" class="btn btn-success btn-block">Register</button>

                    <div class="text-center" style="margin-top: 10px;">
                        Already Registered? <a href="index.php">Sign in</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/js/bootstrap.min.js"></script>

    <script>
    function userAvailability() {
        $("#loaderIcon").show();
        $.ajax({
            url: "check_availability.php",
            data: 'email=' + $("#email").val(),
            type: "POST",
            success: function (data) {
                $("#user-availability-status1").html(data);
                $("#loaderIcon").hide();
            },
            error: function () { }
        });
    }

    $(document).ready(function () {
        $("#otpBlock").hide();

        $("#sendOtpBtn").click(function (e) {
            e.preventDefault();
            const email = $("#email").val();
            if (!email) {
                alert("Please enter email before sending OTP.");
                return;
            }

            $.get("send-otp.php?email=" + encodeURIComponent(email), function (response) {
                alert(response); // optional, shows "OTP sent"
                $("#otpBlock").slideDown();
            });
        });
    });
    </script>
</body>
</html>
