<?php
session_start();
include '../config/db.php';
include 'admin_auth.php';

require_role(['Super Admin', 'Admin']);

if (!isset($_GET['id'])) {
    header("Location: manage_sellers.php");
    exit();
}

$seller_id = $_GET['id'];

$sql = "DELETE FROM sellers WHERE seller_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $seller_id);
mysqli_stmt_execute($stmt);

header("Location: manage_sellers.php");
exit();
?>