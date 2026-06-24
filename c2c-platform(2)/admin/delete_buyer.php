<?php
session_start();
include '../config/db.php';
include 'admin_auth.php';

require_role(['Super Admin', 'Admin']);

if (!isset($_GET['id'])) {
    header("Location: manage_buyers.php");
    exit();
}

$buyer_id = $_GET['id'];

$sql = "DELETE FROM buyers WHERE buyer_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $buyer_id);
mysqli_stmt_execute($stmt);

header("Location: manage_buyers.php");
exit();
?>