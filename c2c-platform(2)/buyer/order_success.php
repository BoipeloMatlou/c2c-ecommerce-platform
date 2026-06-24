<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['buyer_id'])) {
    header("Location: buyer_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: buyer_dashboard.php");
    exit();
}

$buyer_id = $_SESSION['buyer_id'];
$order_id = $_GET['id'];

$sql = "SELECT * FROM orders
        WHERE order_id = ?
        AND buyer_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $order_id, $buyer_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: buyer_dashboard.php");
    exit();
}

$order = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Successful</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include '../includes/topnav.php'; ?>
<?php include '../includes/mainnav.php'; ?>

<div class="order-success-page">

    <div class="order-success-card">
        <h1>Order Placed Successfully</h1>

        <p>
            Your order has been placed and your payment is currently being held by the platform.
        </p>

        <div class="order-success-details">
            <p><strong>Order Number:</strong> #<?php echo $order['order_id']; ?></p>
            <p><strong>Total Amount:</strong> R<?php echo number_format($order['total_amount'], 2); ?></p>
            <p><strong>Order Status:</strong> <?php echo htmlspecialchars($order['order_status']); ?></p>
            <p><strong>Payment Status:</strong> <?php echo htmlspecialchars($order['payment_status']); ?></p>
        </div>

        <p class="escrow-note">
            The seller will only receive payment after delivery is confirmed and you confirm that you received the product.
        </p>

        <div class="order-success-actions">
            <a href="../products/products.php">Continue Shopping</a>
            <a href="buyer_orders.php" class="secondary">View My Orders</a>
        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>