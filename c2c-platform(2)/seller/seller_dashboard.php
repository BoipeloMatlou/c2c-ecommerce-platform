<?php
session_start();

if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}

$seller_name = $_SESSION['seller_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-page">

    <aside class="seller-sidebar">
        <h2>C2C Seller</h2>

        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="add_product.php">Add Product</a>
        <a href="my_products.php">My Products</a>
	<a href="seller_orders.php">My Orders</a>
        <a href="seller_logout.php">Logout</a>
    </aside>

    <main class="dashboard-content">
        <h1>Welcome, <?php echo htmlspecialchars($seller_name); ?></h1>
        <p>Manage your products and seller activity from here.</p>

        <div class="dashboard-cards">
            <a href="add_product.php" class="dashboard-card">
                <h3>Add Product</h3>
                <p>List a new item for customers to buy.</p>
            </a>

            <a href="my_products.php" class="dashboard-card">
                <h3>My Products</h3>
                <p>View, edit, or delete your listed products.</p>
            </a>

            <a href="../products/products.php" class="dashboard-card">
                <h3>View Marketplace</h3>
                <p>See how products appear to customers.</p>
            </a>
        </div>
    </main>

</div>

</body>
</html>