<?php
session_start();
error_reporting(0);
include("include/config.php");
if(isset($_POST['submit']))
{
	$username=$_POST['username'];
	$password=md5($_POST['password']);
$ret=mysqli_query($con,"SELECT * FROM admin WHERE username='$username' and password='$password'");
$num=mysqli_fetch_array($ret);
if($num>0)
{
$extra="change-password.php";//
$_SESSION['alogin']=$_POST['username'];
$_SESSION['id']=$num['id'];
$host=$_SERVER['HTTP_HOST'];
$uri=rtrim(dirname($_SERVER['PHP_SELF']),'/\\');
header("location:http://$host$uri/$extra");
exit();
}
else
{
$_SESSION['errmsg']="Invalid username or password";
$extra="index.php";
$host  = $_SERVER['HTTP_HOST'];
$uri  = rtrim(dirname($_SERVER['PHP_SELF']),'/\\');
header("location:http://$host$uri/$extra");
exit();
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Online Furniture Shop | Admin login</title>
	<link type="text/css" href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link type="text/css" href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
	<link type="text/css" href="css/theme.css" rel="stylesheet">
	<link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
	<link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600' rel='stylesheet'>
</head>
<body style="display: flex; flex-direction: column; min-height: 100vh;">

<!-- Navbar -->
<div class="navbar navbar-fixed-top">
    <div class="navbar-inner">
        <div class="container">
            <a class="btn btn-navbar" data-toggle="collapse" data-target=".navbar-inverse-collapse">
                <i class="icon-reorder shaded"></i>
            </a>
            <a class="brand" href="#">
                Online Furniture Shop | Admin
            </a>
            <div class="nav-collapse collapse navbar-inverse-collapse">
                <ul class="nav pull-right">
                    <li><a href="http://localhost/Online-Furniture-Shop/">Back to Portal</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Sign In Wrapper -->
<div class="wrapper" style="flex: 1;">
    <div class="container" style="margin-top: 120px;">
        <div class="row justify-content-center">
            <div class="module module-login span6 offset3" style="padding: 30px 20px;">
                <form class="form-vertical" method="post">
                    <div class="module-head text-center">
                        <h2 style="font-weight: bold;">Admin Sign In</h2>
                    </div>
                    <?php if (!empty($_SESSION['errmsg'])): ?>
                        <div class="alert alert-danger" style="margin: 10px;">
                            <?php
                                echo htmlentities($_SESSION['errmsg']);
                                $_SESSION['errmsg'] = '';
                            ?>
                        </div>
                    <?php endif; ?>
                    <div class="module-body">
                        <div class="control-group">
                            <div class="controls row-fluid">
                                <input class="span12" type="text" name="username" placeholder="Username" required>
                            </div>
                        </div>
                        <div class="control-group">
                            <div class="controls row-fluid">
                                <input class="span12" type="password" name="password" placeholder="Password" required>
                            </div>
                        </div>
                    </div>
                    <div class="module-foot">
                        <div class="control-group">
                            <div class="controls clearfix">
                                <button type="submit" name="submit" class="btn btn-primary btn-large pull-right" style="padding: 10px 25px;">Login</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Footer pushed down -->
<div class="footer" style="background: #f8f8f8; padding: 15px 0; text-align: center;">
    <div class="container">
        <b class="copyright">&copy; 2025 Online Furniture Shop</b> - All rights reserved | Developed by <strong>Babita Oli</strong>
    </div>
</div>

<!-- Scripts -->
<script src="scripts/jquery-1.9.1.min.js"></script>
<script src="scripts/jquery-ui-1.10.1.custom.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
</body>
