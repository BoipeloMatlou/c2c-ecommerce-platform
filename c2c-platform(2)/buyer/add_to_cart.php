<?php
session_start();
include '../config/db.php';

if (!isset($_GET['id'])) {
    echo "missing_product_id";
    exit();
}

$product_id = $_GET['id'];
$buyer_session_id = session_id();
$buyer_id = isset($_SESSION['buyer_id']) ? $_SESSION['buyer_id'] : null;

if ($buyer_id !== null) {
    $check_sql = "SELECT * FROM cart 
                  WHERE product_id = ?
                  AND (buyer_id = ? OR buyer_session_id = ?)";

    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "iis", $product_id, $buyer_id, $buyer_session_id);
} else {
    $check_sql = "SELECT * FROM cart 
                  WHERE product_id = ?
                  AND buyer_session_id = ?";

    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "is", $product_id, $buyer_session_id);
}

mysqli_stmt_execute($check_stmt);
$result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($result) > 0) {
    $cart_item = mysqli_fetch_assoc($result);
    $cart_id = $cart_item['cart_id'];

    $update_sql = "UPDATE cart 
                   SET quantity = quantity + 1
                   WHERE cart_id = ?";

    $update_stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($update_stmt, "i", $cart_id);
    mysqli_stmt_execute($update_stmt);
} else {
    $insert_sql = "INSERT INTO cart 
                   (buyer_id, buyer_session_id, product_id, quantity)
                   VALUES (?, ?, ?, 1)";

    $insert_stmt = mysqli_prepare($conn, $insert_sql);
    mysqli_stmt_bind_param($insert_stmt, "isi", $buyer_id, $buyer_session_id, $product_id);
    mysqli_stmt_execute($insert_stmt);
}

echo "success";
exit();
?>