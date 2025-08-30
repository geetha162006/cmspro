<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("admin/include/config.php");

if(isset($_POST['submit']))
{
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    error_log("Login attempt: username/email = $username, password hash = $password");

    // Check admin login
    $ret = mysqli_query($con, "SELECT * FROM admin WHERE username='$username' and password='$password'");
    if(!$ret){
        error_log("Admin query failed: " . mysqli_error($con));
    }
    error_log("Admin query returned rows: " . ($ret ? mysqli_num_rows($ret) : '0'));
    if($ret && mysqli_num_rows($ret) > 0)
    {
        $num = mysqli_fetch_array($ret);
        $_SESSION['alogin'] = $num['username'];
        $_SESSION['id'] = $num['id'];
        $host = $_SERVER['HTTP_HOST'];
        $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
        header("location:http://$host$uri/admin/dashboard.php");
        exit();
    }
    else
    {
        // Check user login
        $ret1 = mysqli_query($con, "SELECT * FROM users WHERE (username='$username' OR email='$username') and password='$password'");
        if(!$ret1){
            error_log("User query failed: " . mysqli_error($con));
        }
        error_log("User query returned rows: " . ($ret1 ? mysqli_num_rows($ret1) : '0'));
        if($ret1 && mysqli_num_rows($ret1) > 0)
        {
            $num1 = mysqli_fetch_array($ret1);
            $_SESSION['userlogin'] = $num1['username'];
            $_SESSION['uid'] = $num1['id'];
            $host = $_SERVER['HTTP_HOST'];
            $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
            header("location:http://$host$uri/users/user-dashboard.php");
            exit();
        }
        else
        {
            $_SESSION['errmsg'] = "Invalid username or password";
            header("location:login.php");
            exit();
        }
    }
}
else
{
    header("location:login.php");
    exit();
}
?>
