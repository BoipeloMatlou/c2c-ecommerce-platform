<?php
session_start();
include '../config/db.php';
include 'admin_auth.php';

require_role(['Super Admin', 'Admin']);

$sql = "SELECT orders.*, buyers.buyer_name
        FROM orders
        INNER JOIN buyers ON orders.buyer_id = buyers.buyer_id
        ORDER BY orders.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-page">
    <aside class="seller-sidebar">
        <h2>C2C Admin</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_buyers.php">Manage Buyers</a>
        <a href="manage_sellers.php">Manage Sellers</a>
        <a href="manage_products.php">Manage Products</a>
        <a href="manage_orders.php" class="active">Manage Orders</a>
        <a href="manage_claims.php">Claims & Refunds</a>

        <?php if ($_SESSION['admin_role'] == 'Super Admin'): ?>
            <a href="manage_admins.php">Manage Admins</a>
        <?php endif; ?>

        <a href="admin_logout.php">Logout</a>
    </aside>

    <main class="dashboard-content">
        <h1>Manage Orders</h1>
        <p>View all orders, delivery statuses, payment statuses, claims, and refunds.</p>

        <div class="orders-list">
            <?php while ($order = mysqli_fetch_assoc($result)): ?>
                <div class="order-card">
                    <div>
                        <h2>Order #<?php echo $order['order_id']; ?></h2>
                        <p><strong>Buyer:</strong> <?php echo htmlspecialchars($order['buyer_name']); ?></p>
                        <p><strong>Total:</strong> R<?php echo number_format($order['total_amount'], 2); ?></p>
                        <p><strong>Date:</strong> <?php echo $order['created_at']; ?></p>
                    </div>

                    <div>
                        <p><strong>Order Status:</strong> <?php echo htmlspecialchars($order['order_status']); ?></p>
                        <p><strong>Payment Status:</strong> <?php echo htmlspecialchars($order['payment_status']); ?></p>
                        <p><strong>Delivery Status:</strong> <?php echo htmlspecialchars($order['delivery_status']); ?></p>
                        <p><strong>Claim:</strong> <?php echo htmlspecialchars($order['claim_status']); ?></p>
                        <p><strong>Refund:</strong> <?php echo htmlspecialchars($order['refund_status']); ?></p>
                    </div>

                    <div>
                        <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>

                        <?php if (!empty($order['buyer_confirmation_deadline'])): ?>
                            <p><strong>Buyer Deadline:</strong><br><?php echo $order['buyer_confirmation_deadline']; ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </main>
</div>

</body>
</html>