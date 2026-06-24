<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['buyer_id'])) {
    header("Location: buyer_login.php");
    exit();
}

$buyer_id = $_SESSION['buyer_id'];

$sql = "SELECT * FROM orders
        WHERE buyer_id = ?
        ORDER BY created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $buyer_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include '../includes/topnav.php'; ?>
<?php include '../includes/mainnav.php'; ?>

<div class="orders-page">
    <h1>My Orders</h1>
    <p>View your order history and payment status.</p>

    <?php if (mysqli_num_rows($result) > 0): ?>

        <div class="orders-list">

            <?php while ($order = mysqli_fetch_assoc($result)): ?>

                <div class="order-card">
                    <div>
                        <h2>Order #<?php echo $order['order_id']; ?></h2>
                        <p>Date: <?php echo $order['created_at']; ?></p>
                        <p>Total: R<?php echo number_format($order['total_amount'], 2); ?></p>
                    </div>

                    <div>
                        <p><strong>Order Status:</strong> <?php echo htmlspecialchars($order['order_status']); ?></p>
                        <p><strong>Payment Status:</strong> <?php echo htmlspecialchars($order['payment_status']); ?></p>
                    </div>

                    <a href="order_details.php?id=<?php echo $order['order_id']; ?>" class="order-btn">
                        View Details
                    </a>
                </div>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <div class="empty-state">
            <h2>No orders yet</h2>
            <p>You have not placed any orders.</p>
            <a href="../products/products.php">Browse Products</a>
        </div>

    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>