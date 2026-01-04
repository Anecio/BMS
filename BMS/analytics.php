<?php
session_start();
include "connect.php";
if(!isset($_SESSION['user_id'])) header("Location:index.php");
?>
<!DOCTYPE html>
<html>
<head><title>Analytics</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<?php include "includes/sidebar.php"; ?>
<div class="main-content">
<h1>Analytics</h1>

<div class="cards">
<div class="card">Revenue<br>₱<?php
$r=mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total_amount) t FROM sales"));
echo number_format($r['t'],2); ?></div>
<div class="card">Sales<br><?php echo mysqli_num_rows(mysqli_query($conn,"SELECT * FROM sales")); ?></div>
</div>

<h2>Top Products</h2>
<table>
<tr><th>Product</th><th>Qty</th><th>Revenue</th></tr>
<?php
$q=mysqli_query($conn,"SELECT p.product_name,SUM(sd.quantity) q,
SUM(sd.quantity*sd.price) r FROM sales_details sd
JOIN products p ON sd.product_id=p.product_id GROUP BY sd.product_id");
while($t=mysqli_fetch_assoc($q)){
echo "<tr><td>{$t['product_name']}</td><td>{$t['q']}</td><td>{$t['r']}</td></tr>";
}
?>
</table>
</div>
</body>
</html>
