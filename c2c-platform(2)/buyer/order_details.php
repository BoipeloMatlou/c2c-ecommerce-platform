<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['buyer_id'])) {
    header("Location: buyer_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: buyer_orders.php");
    exit();
}

$buyer_id = $_SESSION['buyer_id'];
$order_id = $_GET['id'];

$order_sql = "SELECT * FROM orders
              WHERE order_id = ?
              AND buyer_id = ?";

$order_stmt = mysqli_prepare($conn, $order_sql);
mysqli_stmt_bind_param($order_stmt, "ii", $order_id, $buyer_id);
mysqli_stmt_execute($order_stmt);

$order_result = mysqli_stmt_get_result($order_stmt);

if (mysqli_num_rows($order_result) == 0) {
    header("Location: buyer_orders.php");
    exit();
}

$order = mysqli_fetch_assoc($order_result);

$items_sql = "SELECT order_items.*, products.product_name, products.image, sellers.seller_name
              FROM order_items
              INNER JOIN products ON order_items.product_id = products.product_id
              INNER JOIN sellers ON products.seller_id = sellers.seller_id
              WHERE order_items.order_id = ?";

$items_stmt = mysqli_prepare($conn, $items_sql);
mysqli_stmt_bind_param($items_stmt, "i", $order_id);
mysqli_stmt_execute($items_stmt);

$items_result = mysqli_stmt_get_result($items_stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include '../includes/topnav.php'; ?>
<?php include '../includes/mainnav.php'; ?>

<div class="order-detail-page">

    <a href="buyer_orders.php" class="back-link">← Back to My Orders</a>

    <div class="order-detail-header">
        <h1>Order #<?php echo $order['order_id']; ?></h1>

        <p><strong>Order Status:</strong> <?php echo htmlspecialchars($order['order_status']); ?></p>
        <p><strong>Payment Status:</strong> <?php echo htmlspecialchars($order['payment_status']); ?></p>
        <p><strong>Delivery Status:</strong> <?php echo htmlspecialchars($order['delivery_status']); ?></p>
        <p><strong>Buyer Confirmed:</strong> <?php echo htmlspecialchars($order['buyer_confirmed']); ?></p>
        <p><strong>Claim Status:</strong> <?php echo htmlspecialchars($order['claim_status']); ?></p>
        <p><strong>Refund Status:</strong> <?php echo htmlspecialchars($order['refund_status']); ?></p>
        <p><strong>Total:</strong> R<?php echo number_format($order['total_amount'], 2); ?></p>
        <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
        <p><strong>Delivery Address:</strong> <?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?></p>

        <?php if (!empty($order['buyer_confirmation_deadline'])): ?>
            <p><strong>Buyer Confirmation Deadline:</strong> <?php echo htmlspecialchars($order['buyer_confirmation_deadline']); ?></p>
        <?php endif; ?>
    </div>

    <h2>Items Ordered</h2>

    <div class="order-items-list">

        <?php while ($item = mysqli_fetch_assoc($items_result)): ?>

            <div class="order-item-card">

                <?php if (!empty($item['image'])): ?>
                    <img src="../uploads/products/<?php echo htmlspecialchars($item['image']); ?>" alt="Product Image">
                <?php else: ?>
                    <div class="cart-no-image">No Image</div>
                <?php endif; ?>

                <div>
                    <h3><?php echo htmlspecialchars($item['product_name']); ?></h3>
                    <p>Seller: <?php echo htmlspecialchars($item['seller_name']); ?></p>
                    <p>Quantity: <?php echo $item['quantity']; ?></p>
                    <p>Price: R<?php echo number_format($item['price'], 2); ?></p>
                    <p>Subtotal: R<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                </div>

            </div>

        <?php endwhile; ?>

    </div>

    <div class="buyer-order-actions">

        <?php if ($order['delivery_status'] == 'Delivered' 
            && $order['buyer_confirmed'] == 0 
            && $order['claim_status'] == 'No Claim' 
            && $order['refund_status'] == 'No Refund'): ?>

            <a 
                href="confirm_receipt.php?id=<?php echo $order['order_id']; ?>" 
                class="detail-btn"
                onclick="return confirm('Confirm that you received this order?');"
            >
                Confirm Received
            </a>

            <a 
                href="log_claim.php?id=<?php echo $order['order_id']; ?>" 
                class="detail-btn secondary"
            >
                Log Not Received Claim
            </a>

            <a 
                href="request_refund.php?id=<?php echo $order['order_id']; ?>" 
                class="detail-btn secondary"
            >
                Request Refund
            </a>

        <?php elseif ($order['buyer_confirmed'] == 1): ?>

            <div class="dashboard-message">
                You have confirmed receiving this order. Payment has been released to the seller.
            </div>

        <?php elseif ($order['claim_status'] == 'Open'): ?>

            <div class="dashboard-message">
                You have logged a claim for this order. Payment is still being held.
            </div>

        <?php elseif ($order['refund_status'] == 'Requested'): ?>

            <div class="dashboard-message">
                You have requested a refund. Payment is still being held while your request is reviewed.
            </div>

        <?php else: ?>

            <div class="dashboard-message">
                Seller has not confirmed delivery yet. You will be able to confirm receipt, log a claim, or request a refund after delivery is confirmed.
            </div>

        <?php endif; ?>

    </div>

</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>