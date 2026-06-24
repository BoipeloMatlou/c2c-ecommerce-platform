<?php
session_start();
include '../config/db.php';
include 'admin_auth.php';

require_role(['Super Admin', 'Admin', 'Support']);

$sql = "SELECT 
            orders.*,
            buyers.buyer_name
        FROM orders
        INNER JOIN buyers ON orders.buyer_id = buyers.buyer_id
        WHERE orders.claim_status = 'Open'
        OR orders.refund_status = 'Requested'
        ORDER BY orders.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Claims & Refunds</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-page">

    <aside class="seller-sidebar">
        <h2>C2C Admin</h2>

        <a href="dashboard.php">Dashboard</a>

        <?php if ($_SESSION['admin_role'] == 'Super Admin' || $_SESSION['admin_role'] == 'Admin'): ?>
            <a href="manage_buyers.php">Manage Buyers</a>
            <a href="manage_sellers.php">Manage Sellers</a>
            <a href="manage_products.php">Manage Products</a>
            <a href="manage_orders.php">Manage Orders</a>
        <?php endif; ?>

        <a href="manage_claims.php" class="active">Claims & Refunds</a>

        <?php if ($_SESSION['admin_role'] == 'Super Admin'): ?>
            <a href="manage_admins.php">Manage Admins</a>
        <?php endif; ?>

        <a href="admin_logout.php">Logout</a>
    </aside>

    <main class="dashboard-content">
        <h1>Claims & Refunds</h1>
        <p>Review buyer disputes and refund requests.</p>

        <?php if (mysqli_num_rows($result) > 0): ?>

            <div class="orders-list">

                <?php while ($order = mysqli_fetch_assoc($result)): ?>

                    <div class="order-card">
                        <div>
                            <h2>Order #<?php echo $order['order_id']; ?></h2>
                            <p><strong>Buyer:</strong> <?php echo htmlspecialchars($order['buyer_name']); ?></p>
                            <p><strong>Total:</strong> R<?php echo number_format($order['total_amount'], 2); ?></p>
                            <p><strong>Order Status:</strong> <?php echo htmlspecialchars($order['order_status']); ?></p>
                            <p><strong>Payment Status:</strong> <?php echo htmlspecialchars($order['payment_status']); ?></p>
                        </div>

                        <div>
                            <p><strong>Claim Status:</strong> <?php echo htmlspecialchars($order['claim_status']); ?></p>

                            <?php if (!empty($order['claim_reason'])): ?>
                                <p><strong>Claim Reason:</strong> <?php echo htmlspecialchars($order['claim_reason']); ?></p>
                            <?php endif; ?>

                            <p><strong>Refund Status:</strong> <?php echo htmlspecialchars($order['refund_status']); ?></p>

                            <?php if (!empty($order['refund_reason'])): ?>
                                <p><strong>Refund Reason:</strong> <?php echo htmlspecialchars($order['refund_reason']); ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="admin-action-stack">
                            <?php if ($order['claim_status'] == 'Open'): ?>
                                <a 
                                    href="approve_claim.php?id=<?php echo $order['order_id']; ?>" 
                                    class="order-btn"
                                    onclick="return confirm('Approve this claim and refund the buyer?');"
                                >
                                    Approve Claim
                                </a>

                                <a 
                                    href="reject_claim.php?id=<?php echo $order['order_id']; ?>" 
                                    class="order-btn danger-btn"
                                    onclick="return confirm('Reject this claim and release payment to seller?');"
                                >
                                    Reject Claim
                                </a>
                            <?php endif; ?>

                            <?php if ($order['refund_status'] == 'Requested'): ?>
                                <a 
                                    href="approve_refund.php?id=<?php echo $order['order_id']; ?>" 
                                    class="order-btn"
                                    onclick="return confirm('Approve this refund request?');"
                                >
                                    Approve Refund
                                </a>

                                <a 
                                    href="reject_refund.php?id=<?php echo $order['order_id']; ?>" 
                                    class="order-btn danger-btn"
                                    onclick="return confirm('Reject this refund and release payment to seller?');"
                                >
                                    Reject Refund
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                <?php endwhile; ?>

            </div>

        <?php else: ?>

            <div class="empty-state">
                <h2>No claims or refunds</h2>
                <p>There are no active disputes or refund requests right now.</p>
            </div>

        <?php endif; ?>

    </main>

</div>

</body>
</html>