<?php
session_start();
include '../config/db.php';
include 'admin_auth.php';

require_role(['Super Admin', 'Admin']);

$sql = "SELECT products.*, sellers.seller_name
        FROM products
        INNER JOIN sellers ON products.seller_id = sellers.seller_id
        ORDER BY products.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-page">
    <aside class="seller-sidebar">
        <h2>C2C Admin</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_buyers.php">Manage Buyers</a>
        <a href="manage_sellers.php">Manage Sellers</a>
        <a href="manage_products.php" class="active">Manage Products</a>
        <a href="manage_orders.php">Manage Orders</a>
        <a href="manage_claims.php">Claims & Refunds</a>

        <?php if ($_SESSION['admin_role'] == 'Super Admin'): ?>
            <a href="manage_admins.php">Manage Admins</a>
        <?php endif; ?>

        <a href="admin_logout.php">Logout</a>
    </aside>

    <main class="dashboard-content">
        <h1>Manage Products</h1>
        <p>View marketplace product listings.</p>

        <div class="seller-products-grid">
            <?php while ($product = mysqli_fetch_assoc($result)): ?>
                <div class="seller-product-card">

                    <?php if (!empty($product['image'])): ?>
                        <img src="../uploads/products/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image">
                    <?php else: ?>
                        <div class="no-image">No Image</div>
                    <?php endif; ?>

                    <div class="seller-product-info">
                        <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                        <p><strong>Seller:</strong> <?php echo htmlspecialchars($product['seller_name']); ?></p>
                        <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?></p>
                        <p><strong>Price:</strong> R<?php echo number_format($product['price'], 2); ?></p>
                        <p><strong>Stock:</strong> <?php echo $product['stock_quantity']; ?></p>

                        <div class="product-actions">
<a 
    href="delete_product.php?id=<?php echo $product['product_id']; ?>" 
    class="delete-link"
    onclick="return confirm('Remove this product from the marketplace?');"
>
    Delete
</a>
                            <a href="../products/product_details.php?id=<?php echo $product['product_id']; ?>">View</a>
                        </div>
                    </div>

                </div>
            <?php endwhile; ?>
        </div>
    </main>
</div>

</body>
</html>