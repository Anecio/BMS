<?php
session_start();
include "connect.php";
if ($_SESSION['role'] !== 'admin') header("Location: dashboard.php");

if (isset($_GET['admin'])) {
    mysqli_query($conn,"UPDATE users SET role='admin' WHERE user_id=".$_GET['admin']);
}
if (isset($_GET['staff'])) {
    mysqli_query($conn,"UPDATE users SET role='staff' WHERE user_id=".$_GET['staff']);
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Users</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/sidebar.php"; ?>

<div class="main-content">
<h1>User Management</h1>

<table>
<tr><th>Name</th><th>Username</th><th>Role</th><th>Action</th></tr>

<?php
$q = mysqli_query($conn,"SELECT * FROM users");
while ($u = mysqli_fetch_assoc($q)) {
echo "<tr>
<td>{$u['fullname']}</td>
<td>{$u['username']}</td>
<td>{$u['role']}</td>
<td>
<a href='?admin={$u['user_id']}'>Admin</a> |
<a href='?staff={$u['user_id']}'>Staff</a>
</td>
</tr>";
}
?>
</table>
</div>

</body>
</html>
