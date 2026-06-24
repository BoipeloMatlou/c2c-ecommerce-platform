<?php
session_start();
include '../config/db.php';

$buyer_session_id = session_id();
$buyer_id = isset($_SESSION['buyer_id']) ? $_SESSION['buyer_id'] : null;

if ($buyer_id !== null) {
    $sql = "SELECT cart.*, products.product_name, products.price, products.image
            FROM cart
            INNER JOIN products ON cart.product_id = products.product_id
            WHERE cart.buyer_id = ?
            OR cart.buyer_session_id = ?
            ORDER BY cart.created_at DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is", $buyer_id, $buyer_session_id);
} else {
    $sql = "SELECT cart.*, products.product_name, products.price, products.image
            FROM cart
            INNER JOIN products ON cart.product_id = products.product_id
            WHERE cart.buyer_session_id = ?
            ORDER BY cart.created_at DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $buyer_session_id);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include '../includes/topnav.php'; ?>
<?php include '../includes/mainnav.php'; ?>

<div class="cart-page">
    <h1>My Cart</h1>

    <?php if (mysqli_num_rows($result) > 0): ?>

        <div class="cart-layout">

            <div class="cart-items">

                <?php while ($item = mysqli_fetch_assoc($result)): ?>

                    <?php
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>

                    <div class="cart-item">

                        <?php if (!empty($item['image'])): ?>
                            <img src="../uploads/products/<?php echo htmlspecialchars($item['image']); ?>" alt="Product Image">
                        <?php else: ?>
                            <div class="cart-no-image">No Image</div>
                        <?php endif; ?>

                        <div class="cart-item-info">
                            <h3><?php echo htmlspecialchars($item['product_name']); ?></h3>

                            <p>Price: R<?php echo number_format($item['price'], 2); ?></p>

                            <div class="cart-quantity-controls">
                                <a href="decrease_cart_quantity.php?id=<?php echo $item['cart_id']; ?>">−</a>

                                <span><?php echo $item['quantity']; ?></span>

                                <a href="add_to_cart.php?id=<?php echo $item['product_id']; ?>">+</a>
                            </div>

                            <p>Subtotal: R<?php echo number_format($subtotal, 2); ?></p>

                            <a 
                                href="remove_from_cart.php?id=<?php echo $item['cart_id']; ?>" 
                                class="remove-cart-link"
                                onclick="return confirm('Remove this product from your cart?');"
                            >
                                Remove
                            </a>
                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

            <div class="cart-summary">
                <h2>Order Summary</h2>

                <p>Total:</p>
                <h3>R<?php echo number_format($total, 2); ?></h3>

                <a href="checkout.php" class="checkout-btn">
                    Proceed to Checkout
                </a>
            </div>

        </div>

    <?php else: ?>

        <div class="empty-state">
            <h2>Your cart is empty</h2>
            <p>Browse products and add items to your cart.</p>
            <a href="../products/products.php">Browse Products</a>
        </div>

    <?php endif; ?>

</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>