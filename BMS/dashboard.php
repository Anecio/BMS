<?php
session_start();
include "connect.php";
if(!isset($_SESSION['user_id'])) header("Location:index.php");
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include "includes/sidebar.php"; ?>
<div class="main-content">
<h1>Dashboard</h1>
<p>Welcome, <?php echo $_SESSION['fullname']; ?></p>

<div class="cards">
<div class="card">Products<br><?php echo mysqli_num_rows(mysqli_query($conn,"SELECT * FROM products")); ?></div>
<div class="card">Customers<br><?php echo mysqli_num_rows(mysqli_query($conn,"SELECT * FROM customers")); ?></div>
<div class="card">Sales<br><?php echo mysqli_num_rows(mysqli_query($conn,"SELECT * FROM sales")); ?></div>
</div>
</div>
</body>
</html>
