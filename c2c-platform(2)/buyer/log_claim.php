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
$message = "";

$check_sql = "SELECT * FROM orders
              WHERE order_id = ?
              AND buyer_id = ?
              AND delivery_status = 'Delivered'
              AND buyer_confirmed = 0";

$check_stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($check_stmt, "ii", $order_id, $buyer_id);
mysqli_stmt_execute($check_stmt);

$result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: buyer_orders.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $claim_reason = trim($_POST['claim_reason']);

    if (empty($claim_reason)) {
        $message = "Please explain why you are logging a claim.";
    } else {
        $update_sql = "UPDATE orders
                       SET 
                            claim_status = 'Open',
                            claim_reason = ?,
                            order_status = 'Disputed',
                            payment_status = 'Held'
                       WHERE order_id = ?
                       AND buyer_id = ?";

        $update_stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($update_stmt, "sii", $claim_reason, $order_id, $buyer_id);
        mysqli_stmt_execute($update_stmt);

        header("Location: order_details.php?id=" . $order_id);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Log Claim</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include '../includes/topnav.php'; ?>
<?php include '../includes/mainnav.php'; ?>

<div class="checkout-page">
    <h1>Log Not Received Claim</h1>
    <p>Explain why you are claiming that the order was not received.</p>

    <?php if (!empty($message)): ?>
        <div class="dashboard-message"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="checkout-form-card">
        <form method="POST">
            <label>Claim Reason</label>
            <textarea name="claim_reason" rows="6" required></textarea>

            <button type="submit" class="checkout-btn">
                Submit Claim
            </button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>