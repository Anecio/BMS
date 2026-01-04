<?php
session_start();
include "connect.php";
if(!isset($_SESSION['user_id'])) header("Location:index.php");

if(isset($_POST['add'])){
 mysqli_query($conn,"INSERT INTO customers(customer_name,contact)
 VALUES('{$_POST['name']}','{$_POST['contact']}')");
}
?>
<!DOCTYPE html>
<html>
<head><title>Customers</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<?php include "includes/sidebar.php"; ?>
<div class="main-content">
<h1>Customers</h1>
<form method="POST">
<input name="name" placeholder="Customer Name" required>
<input name="contact" placeholder="Contact">
<button name="add">Add</button>
</form>
<table class="center-table">
<tr><th>Name</th><th>Contact</th></tr>
<?php
$q=mysqli_query($conn,"SELECT * FROM customers");
while($c=mysqli_fetch_assoc($q)){
echo "<tr><td>{$c['customer_name']}</td><td>{$c['contact']}</td></tr>";
}
?>
</table>
</div>
</body>
</html>
