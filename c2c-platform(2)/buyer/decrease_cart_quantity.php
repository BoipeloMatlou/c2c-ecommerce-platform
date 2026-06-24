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
    $sql = "SELECT * FROM cart 
            WHERE cart_id = ? 
            AND (buyer_id = ? OR buyer_session_id = ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iis", $cart_id, $buyer_id, $buyer_session_id);
} else {
    $sql = "SELECT * FROM cart 
            WHERE cart_id = ? 
            AND buyer_session_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is", $cart_id, $buyer_session_id);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 1) {
    $cart_item = mysqli_fetch_assoc($result);

    if ($cart_item['quantity'] > 1) {
        $update_sql = "UPDATE cart SET quantity = quantity - 1 WHERE cart_id = ?";
        $update_stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($update_stmt, "i", $cart_id);
        mysqli_stmt_execute($update_stmt);
    } else {
        $delete_sql = "DELETE FROM cart WHERE cart_id = ?";
        $delete_stmt = mysqli_prepare($conn, $delete_sql);
        mysqli_stmt_bind_param($delete_stmt, "i", $cart_id);
        mysqli_stmt_execute($delete_stmt);
    }
}

header("Location: user_cart.php");
exit();
?>