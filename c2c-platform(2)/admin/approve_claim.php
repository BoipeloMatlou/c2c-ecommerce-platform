<?php
session_start();
include '../config/db.php';
include 'admin_auth.php';

require_role(['Super Admin', 'Admin', 'Support']);

if (!isset($_GET['id'])) {
    header("Location: manage_claims.php");
    exit();
}

$order_id = $_GET['id'];

$sql = "UPDATE orders
        SET 
            claim_status = 'Approved',
            refund_status = 'Approved',
            order_status = 'Refunded',
            payment_status = 'Refunded'
        WHERE order_id = ?
        AND claim_status = 'Open'";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);

$payment_sql = "UPDATE payments
                SET payment_status = 'Refunded'
                WHERE order_id = ?";

$payment_stmt = mysqli_prepare($conn, $payment_sql);
mysqli_stmt_bind_param($payment_stmt, "i", $order_id);
mysqli_stmt_execute($payment_stmt);

header("Location: manage_claims.php");
exit();
?>