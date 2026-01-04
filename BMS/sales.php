<?php
session_start();
include "connect.php";
if(!isset($_SESSION['user_id'])) header("Location:index.php");

if(isset($_POST['sell'])){
 $c=$_POST['customer'];
 $p=$_POST['product'];
 $q=$_POST['qty'];
 $price=mysqli_fetch_assoc(mysqli_query($conn,"SELECT price FROM products WHERE product_id=$p"))['price'];
 $total=$price*$q;

 mysqli_query($conn,"INSERT INTO sales(customer_id,user_id,sale_date,total_amount)
 VALUES($c,{$_SESSION['user_id']},CURDATE(),$total)");
 $sid=mysqli_insert_id($conn);

 mysqli_query($conn,"INSERT INTO sales_details(sale_id,product_id,quantity,price)
 VALUES($sid,$p,$q,$price)");
}
?>
<!DOCTYPE html>
<html>
<head><title>Sales</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<?php include "includes/sidebar.php"; ?>
<div class="main-content">
<h1>Sales</h1>
<form method="POST">
<select name="customer"><?php
$c=mysqli_query($conn,"SELECT * FROM customers");
while($r=mysqli_fetch_assoc($c)) echo "<option value='{$r['customer_id']}'>{$r['customer_name']}</option>";
?></select>
<select name="product"><?php
$p=mysqli_query($conn,"SELECT * FROM products");
while($r=mysqli_fetch_assoc($p)) echo "<option value='{$r['product_id']}'>{$r['product_name']}</option>";
?></select>
<input name="qty" placeholder="Quantity" required>
<button name="sell">Add Sale</button>
</form>
<table>
<tr><th>Date</th><th>Total</th></tr>
<?php
$s=mysqli_query($conn,"SELECT * FROM sales");
while($r=mysqli_fetch_assoc($s)){
echo "<tr><td>{$r['sale_date']}</td><td>{$r['total_amount']}</td></tr>";
}
?>
</table>
</div>
</body>
</html>
