<?php
session_start();
include "connect.php";

if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM users WHERE username='$u'");
    if (mysqli_num_rows($q)==1) {
        $user = mysqli_fetch_assoc($q);
        if (password_verify($p,$user['password'])) {
            $_SESSION['user_id']=$user['user_id'];
            $_SESSION['fullname']=$user['fullname'];
            $_SESSION['role']=$user['role'];
            header("Location: dashboard.php");
            exit();
        }
    }
    $error="Invalid login credentials";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth">

<div class="auth-card">
<h2>Business Monitoring System</h2>
<p class="subtitle">Login to continue</p>

<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

<form method="POST">
<input name="username" placeholder="Username" required>

<div class="password-box">
<input type="password" id="password" name="password" placeholder="Password" required>
<span onclick="togglePassword()">👁</span>
</div>

<button name="login">Login</button>
</form>

<?php
$reg = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT setting_value FROM system_settings WHERE setting_name='registration'"));
if($reg['setting_value']=="on") echo "<a href='register.php'>Create account</a>";
?>

</div>

<script>
function togglePassword(){
 let p=document.getElementById("password");
 p.type=p.type==="password"?"text":"password";
}
</script>
</body>
</html>
