<?php
session_start();

if (!isset($_SESSION['buyer_id'])) {
    header("Location: buyer_login.php");
    exit();
}

$buyer_name = $_SESSION['buyer_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buyer Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-page">

    <aside class="seller-sidebar">
        <h2>C2C Buyer</h2>

        <a href="buyer_dashboard.php" class="active">Dashboard</a>
        <a href="../products/products.php">Browse Products</a>
        <a href="user_cart.php">My Cart</a>
	<a href="buyer_orders.php">My Orders</a>
        <a href="saved_listings.php">Saved Listings</a>
        <a href="buyer_logout.php">Logout</a>
    </aside>

    <main class="dashboard-content">
        <h1>Welcome, <?php echo htmlspecialchars($buyer_name); ?></h1>
        <p>Browse products, manage your cart, and view saved listings.</p>

        <div class="dashboard-cards">
            <a href="../products/products.php" class="dashboard-card">
                <h3>Browse Products</h3>
                <p>Shop products listed by other customers.</p>
            </a>

            <a href="user_cart.php" class="dashboard-card">
                <h3>My Cart</h3>
                <p>View products you want to buy.</p>
            </a>

            <a href="saved_listings.php" class="dashboard-card">
                <h3>Saved Listings</h3>
                <p>View products you have saved for later.</p>
            </a>
        </div>
    </main>

</div>

</body>
</html>