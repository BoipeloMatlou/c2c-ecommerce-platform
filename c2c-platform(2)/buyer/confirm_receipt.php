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

$check_sql = "SELECT * FROM orders
              WHERE order_id = ?
              AND buyer_id = ?
              AND delivery_status = 'Delivered'
              AND claim_status = 'No Claim'
              AND refund_status = 'No Refund'";

$check_stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($check_stmt, "ii", $order_id, $buyer_id);
mysqli_stmt_execute($check_stmt);

$result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: buyer_orders.php");
    exit();
}

$update_sql = "UPDATE orders
               SET 
                    buyer_confirmed = 1,
                    order_status = 'Completed',
                    payment_status = 'Released',
                    released_at = NOW()
               WHERE order_id = ?
               AND buyer_id = ?";

$update_stmt = mysqli_prepare($conn, $update_sql);
mysqli_stmt_bind_param($update_stmt, "ii", $order_id, $buyer_id);
mysqli_stmt_execute($update_stmt);

$payment_sql = "UPDATE payments
                SET payment_status = 'Released'
                WHERE order_id = ?";

$payment_stmt = mysqli_prepare($conn, $payment_sql);
mysqli_stmt_bind_param($payment_stmt, "i", $order_id);
mysqli_stmt_execute($payment_stmt);

header("Location: order_details.php?id=" . $order_id);
exit();
?>