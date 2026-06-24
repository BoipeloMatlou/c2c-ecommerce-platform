<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['buyer_id'])) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    header("Location: buyer_login.php");
    exit();
}

$buyer_id = $_SESSION['buyer_id'];
$buyer_session_id = session_id();
$message = "";

/* Transfer guest cart to buyer account */
$transfer_sql = "UPDATE cart
                 SET buyer_id = ?
                 WHERE buyer_session_id = ?
                 AND buyer_id IS NULL";

$transfer_stmt = mysqli_prepare($conn, $transfer_sql);
mysqli_stmt_bind_param($transfer_stmt, "is", $buyer_id, $buyer_session_id);
mysqli_stmt_execute($transfer_stmt);

/* Get cart items */
$sql = "SELECT cart.*, products.product_name, products.price, products.image
        FROM cart
        INNER JOIN products ON cart.product_id = products.product_id
        WHERE cart.buyer_id = ?
        ORDER BY cart.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $buyer_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$total = 0;
$cart_items = [];

while ($item = mysqli_fetch_assoc($result)) {
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
    $cart_items[] = $item;
}

/* Place order */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $delivery_address = trim($_POST['delivery_address']);
    $payment_method = trim($_POST['payment_method']);

    if (empty($cart_items)) {
        $message = "Your cart is empty.";
    } elseif (empty($delivery_address) || empty($payment_method)) {
        $message = "Please complete your delivery and payment information.";
    } else {

        $order_sql = "INSERT INTO orders 
                      (buyer_id, total_amount, order_status, payment_status, buyer_confirmed, seller_confirmed, delivery_address, payment_method)
                      VALUES (?, ?, 'Pending', 'Held', 0, 0, ?, ?)";

        $order_stmt = mysqli_prepare($conn, $order_sql);
        mysqli_stmt_bind_param(
            $order_stmt,
            "idss",
            $buyer_id,
            $total,
            $delivery_address,
            $payment_method
        );

        if (mysqli_stmt_execute($order_stmt)) {

            $order_id = mysqli_insert_id($conn);

            foreach ($cart_items as $item) {
                $item_sql = "INSERT INTO order_items 
                             (order_id, product_id, quantity, price)
                             VALUES (?, ?, ?, ?)";

                $item_stmt = mysqli_prepare($conn, $item_sql);
                mysqli_stmt_bind_param(
                    $item_stmt,
                    "iiid",
                    $order_id,
                    $item['product_id'],
                    $item['quantity'],
                    $item['price']
                );

                mysqli_stmt_execute($item_stmt);
            }

            $payment_sql = "INSERT INTO payments 
                            (order_id, amount, payment_status)
                            VALUES (?, ?, 'Held')";

            $payment_stmt = mysqli_prepare($conn, $payment_sql);
            mysqli_stmt_bind_param($payment_stmt, "id", $order_id, $total);
            mysqli_stmt_execute($payment_stmt);

            $clear_sql = "DELETE FROM cart WHERE buyer_id = ?";
            $clear_stmt = mysqli_prepare($conn, $clear_sql);
            mysqli_stmt_bind_param($clear_stmt, "i", $buyer_id);
            mysqli_stmt_execute($clear_stmt);

            header("Location: order_success.php?id=" . $order_id);
            exit();

        } else {
            $message = "Failed to place order.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include '../includes/topnav.php'; ?>
<?php include '../includes/mainnav.php'; ?>

<div class="checkout-page">

    <h1>Checkout</h1>
    <p>Enter your delivery and payment details to place your order.</p>

    <?php if (!empty($message)): ?>
        <div class="dashboard-message">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($cart_items)): ?>

        <form method="POST" class="checkout-layout">

            <div class="checkout-items">

                <div class="checkout-form-card">
                    <h2>Delivery Address</h2>

                    <label>Full Delivery Address</label>
                    <textarea name="delivery_address" rows="5" required placeholder="Street address, suburb, city, province, postal code"></textarea>
                </div>

                <div class="checkout-form-card">
                    <h2>Payment Details</h2>

                    <label>Payment Method</label>
                    <select name="payment_method" required>
                        <option value="">Select payment method</option>
                        <option value="Card">Card</option>
                        <option value="EFT">EFT</option>
                        <option value="Cash On Delivery">Cash On Delivery</option>
                    </select>

                    <label>Cardholder Name</label>
                    <input type="text" placeholder="Example: Boipelo Matlou">

                    <label>Card Number</label>
                    <input type="text" maxlength="19" placeholder="1234 5678 9012 3456">

                    <label>Expiry Date</label>
                    <input type="text" placeholder="MM/YY">

                    <label>CVV</label>
                    <input type="password" maxlength="4" placeholder="123">

                    <p class="escrow-note">
                        This is a simulated payment form for the project. Payment will be marked as held until delivery and receipt are confirmed.
                    </p>
                </div>

                <div class="checkout-form-card">
                    <h2>Cart Items</h2>

                    <?php foreach ($cart_items as $item): ?>
                        <?php $subtotal = $item['price'] * $item['quantity']; ?>

                        <div class="checkout-item small-checkout-item">
                            <?php if (!empty($item['image'])): ?>
                                <img src="../uploads/products/<?php echo htmlspecialchars($item['image']); ?>" alt="Product Image">
                            <?php else: ?>
                                <div class="cart-no-image">No Image</div>
                            <?php endif; ?>

                            <div>
                                <h3><?php echo htmlspecialchars($item['product_name']); ?></h3>
                                <p>Quantity: <?php echo $item['quantity']; ?></p>
                                <p>Subtotal: R<?php echo number_format($subtotal, 2); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>

            <div class="checkout-summary">
                <h2>Order Summary</h2>

                <p>Total Amount:</p>
                <h3>R<?php echo number_format($total, 2); ?></h3>

                <p class="escrow-note">
                    Funds are held by the platform until the seller confirms delivery and the buyer confirms receipt.
                </p>

                <button type="submit" class="checkout-btn">
                    Confirm And Place Order
                </button>
            </div>

        </form>

    <?php else: ?>

        <div class="empty-state">
            <h2>Your cart is empty</h2>
            <p>Add products to your cart before checking out.</p>
            <a href="../products/products.php">Browse Products</a>
        </div>

    <?php endif; ?>

</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>