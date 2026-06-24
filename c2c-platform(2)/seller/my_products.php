<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}

$seller_id = $_SESSION['seller_id'];

$sql = "SELECT * FROM products WHERE seller_id = ? ORDER BY created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $seller_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Products</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-page">

    <aside class="seller-sidebar">
        <h2>C2C Seller</h2>

        <a href="seller_dashboard.php">Dashboard</a>
        <a href="add_product.php">Add Product</a>
        <a href="my_products.php" class="active">My Products</a>
        <a href="seller_logout.php">Logout</a>
    </aside>

    <main class="dashboard-content">
        <h1>My Products</h1>
        <p>View the products you have listed on the marketplace.</p>

        <div class="seller-products-grid">

            <?php if (mysqli_num_rows($result) > 0): ?>

                <?php while ($product = mysqli_fetch_assoc($result)): ?>

                    <div class="seller-product-card">

                        <?php if (!empty($product['image'])): ?>
                            <img src="../uploads/products/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image">
                        <?php else: ?>
                            <div class="no-image">No Image</div>
                        <?php endif; ?>

                        <div class="seller-product-info">
                            <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                            <p class="product-category"><?php echo htmlspecialchars($product['category']); ?></p>
                            <p class="product-price">R<?php echo number_format($product['price'], 2); ?></p>
                            <p class="product-stock">Stock: <?php echo htmlspecialchars($product['stock_quantity']); ?></p>

                            <div class="product-actions">
                                <a href="edit_product.php?id=<?php echo $product['product_id']; ?>">Edit</a>
                                <a href="delete_product.php?id=<?php echo $product['product_id']; ?>" class="delete-link"
onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.');"
>Delete</a>
                            </div>
                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty-state">
                    <h2>No products yet</h2>
                    <p>You have not added any products.</p>
                    <a href="add_product.php">Add your first product</a>
                </div>

            <?php endif; ?>

        </div>
    </main>

</div>

</body>
</html>