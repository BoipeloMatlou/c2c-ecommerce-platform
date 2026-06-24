<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: seller_orders.php");
    exit();
}

$seller_id = $_SESSION['seller_id'];
$order_id = $_GET['id'];

/*
    This checks that the order actually contains a product
    belonging to the logged-in seller.
*/
$check_sql = "SELECT orders.order_id
              FROM orders
              INNER JOIN order_items ON orders.order_id = order_items.order_id
              INNER JOIN products ON order_items.product_id = products.product_id
              WHERE orders.order_id = ?
              AND products.seller_id = ?";

$check_stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($check_stmt, "ii", $order_id, $seller_id);
mysqli_stmt_execute($check_stmt);

$check_result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($check_result) == 0) {
    header("Location: seller_orders.php");
    exit();
}

$update_sql = "UPDATE orders
               SET 
                    delivery_status = 'Delivered',
                    order_status = 'Delivered',
                    delivery_confirmed_at = NOW(),
                    buyer_confirmation_deadline = DATE_ADD(NOW(), INTERVAL 3 DAY)
               WHERE order_id = ?
               AND claim_status = 'No Claim'
               AND refund_status = 'No Refund'";

$update_stmt = mysqli_prepare($conn, $update_sql);
mysqli_stmt_bind_param($update_stmt, "i", $order_id);
mysqli_stmt_execute($update_stmt);

header("Location: seller_orders.php");
exit();
?>