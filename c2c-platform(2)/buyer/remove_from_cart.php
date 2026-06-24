<?php
session_start();
include '../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: user_cart.php");
    exit();
}

$cart_id = $_GET['id'];
$buyer_session_id = session_id();
$buyer_id = isset($_SESSION['buyer_id']) ? $_SESSION['buyer_id'] : null;

if ($buyer_id !== null) {
    $sql = "DELETE FROM cart 
            WHERE cart_id = ? 
            AND (buyer_id = ? OR buyer_session_id = ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iis", $cart_id, $buyer_id, $buyer_session_id);
} else {
    $sql = "DELETE FROM cart 
            WHERE cart_id = ? 
            AND buyer_session_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is", $cart_id, $buyer_session_id);
}

mysqli_stmt_execute($stmt);

header("Location: user_cart.php");
exit();
?>