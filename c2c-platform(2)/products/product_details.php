<?php
session_start();
include '../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$product_id = $_GET['id'];

$sql = "SELECT products.*, sellers.seller_name, sellers.email, sellers.phone
        FROM products
        INNER JOIN sellers ON products.seller_id = sellers.seller_id
        WHERE products.product_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: products.php");
    exit();
}

$product = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['product_name']); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/topnav.php'; ?>
<?php include '../includes/mainnav.php'; ?>

<div class="product-detail-page">

    <a href="products.php" class="back-link">← Back to Products</a>

    <div class="product-detail-card">

        <div class="product-detail-image">
            <?php if (!empty($product['image'])): ?>
                <img src="../uploads/products/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image">
            <?php else: ?>
                <div class="market-no-image">No Image</div>
            <?php endif; ?>
        </div>

        <div class="product-detail-info">
            <p class="market-category">
                <?php echo htmlspecialchars($product['category']); ?>
            </p>

            <h1><?php echo htmlspecialchars($product['product_name']); ?></h1>

            <p class="product-detail-price">
                R<?php echo number_format($product['price'], 2); ?>
            </p>

            <p class="product-detail-stock">
                Stock Available: <?php echo htmlspecialchars($product['stock_quantity']); ?>
            </p>

            <hr>

            <h3>Description</h3>
            <p class="product-detail-description">
                <?php echo nl2br(htmlspecialchars($product['description'])); ?>
            </p>

            <hr>

            <h3>Seller Information</h3>
            <p><strong>Seller:</strong> <?php echo htmlspecialchars($product['seller_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($product['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($product['phone']); ?></p>

            <div class="product-detail-actions">
<button
    type="button"
    class="detail-btn"
    onclick="addToCart(<?php echo $product['product_id']; ?>)"
>
    Add To Cart
</button>

                <a href="../buyer/saved_listings.php?id=<?php echo $product['product_id']; ?>" class="detail-btn secondary">
                    Save Listing
                </a>
            </div>
        </div>

    </div>

</div>
<script>
function addToCart(productId) {
    fetch('../buyer/add_to_cart.php?id=' + productId)
    .then(response => response.text())
    .then(data => {
        if (data.trim() === 'success') {
            alert('Product added to cart');
        } else {
            alert('Could not add product to cart');
        }
    });
}
</script>
</body>
</html>