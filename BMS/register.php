<?php
include "connect.php";
$check=mysqli_fetch_assoc(mysqli_query($conn,
"SELECT setting_value FROM system_settings WHERE setting_name='registration'"));
if($check['setting_value']!=="on") die("Registration disabled");

if(isset($_POST['register'])){
 $name=$_POST['fullname'];
 $user=$_POST['username'];
 $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
 mysqli_query($conn,"INSERT INTO users(fullname,username,password,role)
 VALUES('$name','$user','$pass','staff')");
 header("Location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth">
<div class="auth-card">
<h2>Create Account</h2>
<form method="POST">
<input name="fullname" placeholder="Full Name" required>
<input name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="register">Register</button>
</form>
</div>
</body>
</html>
