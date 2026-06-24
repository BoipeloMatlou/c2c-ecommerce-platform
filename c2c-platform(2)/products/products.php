<?php
session_start();
include '../config/db.php';

$category = "";

if (isset($_GET['category'])) {
    $category = trim($_GET['category']);

    $sql = "SELECT products.*, sellers.seller_name
            FROM products
            INNER JOIN sellers ON products.seller_id = sellers.seller_id
            WHERE products.category = ?
            ORDER BY products.created_at DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $category);
} else {
    $sql = "SELECT products.*, sellers.seller_name
            FROM products
            INNER JOIN sellers ON products.seller_id = sellers.seller_id
            ORDER BY products.created_at DESC";

    $stmt = mysqli_prepare($conn, $sql);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products | C2C Marketplace</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/topnav.php'; ?>
<?php include '../includes/mainnav.php'; ?>
<div class="market-page">

    <section class="market-hero">
        <h1>
            <?php if (!empty($category)): ?>
                <?php echo htmlspecialchars($category); ?> Products
            <?php else: ?>
                Marketplace
            <?php endif; ?>
        </h1>

        <p>Discover products listed by other customers.</p>
    </section>

    <section class="market-products-section">

        <div class="category-filter">
            <a href="products.php">All</a>
            <a href="products.php?category=Electronics">Electronics</a>
            <a href="products.php?category=Food">Food</a>
            <a href="products.php?category=Clothing">Clothing</a>
            <a href="products.php?category=Services">Services</a>
            <a href="products.php?category=Other">Other</a>
        </div>

        <div class="market-products-grid">

            <?php if (mysqli_num_rows($result) > 0): ?>

                <?php while ($product = mysqli_fetch_assoc($result)): ?>

                    <a href="product_details.php?id=<?php echo $product['product_id']; ?>" class="market-product-card">

                        <?php if (!empty($product['image'])): ?>
                            <img src="../uploads/products/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image">
                        <?php else: ?>
                            <div class="market-no-image">No Image</div>
                        <?php endif; ?>

                        <div class="market-product-info">
                            <p class="market-category"><?php echo htmlspecialchars($product['category']); ?></p>

                            <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>

                            <p class="market-seller">
                                Seller: <?php echo htmlspecialchars($product['seller_name']); ?>
                            </p>

                            <p class="market-price">
                                R<?php echo number_format($product['price'], 2); ?>
                            </p>
                        </div>

                    </a>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty-state">
                    <h2>No products found</h2>
                    <p>No products have been listed in this category yet.</p>
                </div>

            <?php endif; ?>

        </div>

    </section>

</div>

</body>
</html>