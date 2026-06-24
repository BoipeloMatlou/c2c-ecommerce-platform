<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}

$seller_id = $_SESSION['seller_id'];

$sql = "SELECT 
            orders.order_id,
            orders.total_amount,
            orders.order_status,
            orders.payment_status,
            orders.delivery_status,
            orders.delivery_confirmed_at,
            orders.buyer_confirmation_deadline,
            orders.claim_status,
            orders.refund_status,
            orders.created_at,
            buyers.buyer_name,
            products.product_name,
            order_items.quantity,
            order_items.price
        FROM order_items
        INNER JOIN orders ON order_items.order_id = orders.order_id
        INNER JOIN products ON order_items.product_id = products.product_id
        INNER JOIN buyers ON orders.buyer_id = buyers.buyer_id
        WHERE products.seller_id = ?
        ORDER BY orders.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $seller_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Orders</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include '../includes/topnav.php'; ?>

<div class="dashboard-page">

    <aside class="seller-sidebar">
        <h2>C2C Seller</h2>

        <a href="dashboard.php">Dashboard</a>
        <a href="add_product.php">Add Product</a>
        <a href="my_products.php">My Products</a>
        <a href="seller_orders.php" class="active">My Orders</a>
        <a href="seller_logout.php">Logout</a>
    </aside>

    <main class="dashboard-content">
        <h1>My Orders</h1>
        <p>View orders for products you have sold.</p>

        <?php if (mysqli_num_rows($result) > 0): ?>

            <div class="orders-list">

                <?php while ($order = mysqli_fetch_assoc($result)): ?>

                    <div class="order-card">
                        <div>
                            <h2>Order #<?php echo $order['order_id']; ?></h2>
                            <p><strong>Product:</strong> <?php echo htmlspecialchars($order['product_name']); ?></p>
                            <p><strong>Buyer:</strong> <?php echo htmlspecialchars($order['buyer_name']); ?></p>
                            <p><strong>Quantity:</strong> <?php echo $order['quantity']; ?></p>
                            <p><strong>Price:</strong> R<?php echo number_format($order['price'], 2); ?></p>
                        </div>

                        <div>
                            <p><strong>Order Status:</strong> <?php echo htmlspecialchars($order['order_status']); ?></p>
                            <p><strong>Payment Status:</strong> <?php echo htmlspecialchars($order['payment_status']); ?></p>
                            <p><strong>Delivery Status:</strong> <?php echo htmlspecialchars($order['delivery_status']); ?></p>
                            <p><strong>Claim:</strong> <?php echo htmlspecialchars($order['claim_status']); ?></p>
                            <p><strong>Refund:</strong> <?php echo htmlspecialchars($order['refund_status']); ?></p>
                        </div>

                        <div>
                            <?php if ($order['delivery_status'] == 'Not Delivered' && $order['claim_status'] == 'No Claim' && $order['refund_status'] == 'No Refund'): ?>

                                <a 
                                    href="confirm_delivery.php?id=<?php echo $order['order_id']; ?>" 
                                    class="order-btn"
                                    onclick="return confirm('Confirm that this product has been delivered?');"
                                >
                                    Confirm Delivered
                                </a>

                            <?php elseif ($order['delivery_status'] == 'Delivered'): ?>

                                <p><strong>Delivered At:</strong><br>
                                    <?php echo $order['delivery_confirmed_at']; ?>
                                </p>

                                <p><strong>Buyer Deadline:</strong><br>
                                    <?php echo $order['buyer_confirmation_deadline']; ?>
                                </p>

                            <?php endif; ?>
                        </div>
                    </div>

                <?php endwhile; ?>

            </div>

        <?php else: ?>

            <div class="empty-state">
                <h2>No orders yet</h2>
                <p>You do not have any product orders yet.</p>
            </div>

        <?php endif; ?>

    </main>

</div>

</body>
</html>