<div class="sidebar">
<h2>BMS</h2>
<a href="dashboard.php">Dashboard</a>
<a href="products.php">Products</a>
<a href="customers.php">Customers</a>
<a href="sales.php">Sales</a>
<a href="analytics.php">Analytics</a>
<?php if($_SESSION['role']=="admin") echo "<a href='users.php'>Users</a>"; ?>
<a href="logout.php">Logout</a>
</div>
