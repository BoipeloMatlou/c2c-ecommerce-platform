<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: my_products.php");
    exit();
}

$product_id = $_GET['id'];
$seller_id = $_SESSION['seller_id'];

$sql = "DELETE FROM products 
        WHERE product_id = ? 
        AND seller_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $product_id, $seller_id);

mysqli_stmt_execute($stmt);

header("Location: my_products.php");
exit();
?>