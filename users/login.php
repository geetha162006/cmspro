<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("../admin/include/config.php");

if(isset($_POST['submit']))
{
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $ret = mysqli_query($con, "SELECT * FROM users WHERE (username='$username' OR email='$username') and password='$password'");
    if($ret && mysqli_num_rows($ret) > 0)
    {
        $num = mysqli_fetch_array($ret);
        if($num > 0){
            $_SESSION['userlogin'] = $num['username'];
            $_SESSION['uid'] = $num['id'];
            $host = $_SERVER['HTTP_HOST'];
            $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
            header("location:http://$host$uri/user-dashboard.php");
            exit();
        } else {
            $_SESSION['errmsg'] = "Invalid username or password";
        }
    }
    else
    {
        $_SESSION['errmsg'] = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>User Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f8ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 320px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 1.5rem;
            font-weight: 600;
            font-size: 1.5rem;
            color: #333;
        }
        .form-control {
            margin-bottom: 1rem;
            height: 2.5rem;
            font-size: 1rem;
        }
        .btn-primary {
            width: 100%;
            padding: 0.5rem;
            font-size: 1.1rem;
            font-weight: 600;
        }
        .error-message {
            color: red;
            margin-bottom: 1rem;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-header">User Sign In</div>
    <?php if(isset($_SESSION['errmsg']) && $_SESSION['errmsg'] != ''): ?>
        <div class="error-message"><?php echo htmlentities($_SESSION['errmsg']); $_SESSION['errmsg'] = ''; ?></div>
    <?php endif; ?>
    <form method="post" action="">
        <input class="form-control" type="text" name="username" placeholder="Email or Username" required />
        <input class="form-control" type="password" name="password" placeholder="Password" required />
        <button type="submit" name="submit" class="btn btn-primary">Login</button>
    </form>
</div>

</body>
</html>
