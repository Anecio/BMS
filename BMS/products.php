<?php
session_start();
include "connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location:index.php");
    exit();
}

/* ADD PRODUCT */
if (isset($_POST['add'])) {
    mysqli_query($conn, "
        INSERT INTO products (product_name, category, price, stock)
        VALUES (
            '{$_POST['name']}',
            '{$_POST['cat']}',
            '{$_POST['price']}',
            '{$_POST['stock']}'
        )
    ");
}

/* SAFE DELETE (OPTION 2) */
if (isset($_GET['del'])) {
    $id = intval($_GET['del']);

    // Check if product has sales
    $check = mysqli_query(
        $conn,
        "SELECT detail_id FROM sales_details WHERE product_id = $id LIMIT 1"
    );

    if (mysqli_num_rows($check) > 0) {
        echo "<script>
            alert('Cannot delete this product because it already has sales records.');
            window.location='products.php';
        </script>";
        exit();
    }

    // Delete if no sales found
    mysqli_query($conn, "DELETE FROM products WHERE product_id = $id");

    header("Location: products.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/sidebar.php"; ?>

<div class="main-content">
    <h1>Products</h1>

    <form method="POST">
        <input name="name" placeholder="Product Name" required>
        <input name="cat" placeholder="Category">
        <input name="price" placeholder="Price" required>
        <input name="stock" placeholder="Stock" required>
        <button name="add">Add</button>
    </form>

    <table>
        <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>

        <?php
        $q = mysqli_query($conn, "SELECT * FROM products");
        while ($p = mysqli_fetch_assoc($q)) {
        ?>
        <tr>
            <td><?php echo $p['product_name']; ?></td>
            <td><?php echo $p['category']; ?></td>
            <td><?php echo $p['price']; ?></td>
            <td><?php echo $p['stock']; ?></td>
            <td>
                <a href="?del=<?php echo $p['product_id']; ?>"
                   onclick="return confirm('Are you sure you want to delete this product?');">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>
</body>
</html>
