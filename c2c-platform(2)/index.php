<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C2C Marketplace</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include 'includes/topnav.php'; ?>
<?php include 'includes/mainnav.php'; ?>

<main>
    <section class="hero-section">
        <div class="hero-content">
            <h1>FOR CUSTOMERS BY CUSTOMERS</h1>
            <a href="products/products.php" class="hero-btn">Browse Products</a>
        </div>
    </section>

    <section class="shop-options">
        <div class="shop-grid">

            <a href="products/products.php?category=Electronics" class="shop-card electronics">
                <h2>Shop Electronics</h2>
            </a>

            <a href="products/products.php?category=Food" class="shop-card food">
                <h2>Shop Food</h2>
            </a>

            <a href="products/products.php?category=Clothing" class="shop-card clothes">
                <h2>Shop Clothes</h2>
            </a>

            <a href="products/products.php?category=Services" class="shop-card services">
                <h2>Shop Services</h2>
            </a>

            <a href="products/products.php" class="shop-card all-products">
                <h2>Browse All</h2>
            </a>

        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>