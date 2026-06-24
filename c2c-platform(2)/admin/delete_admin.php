<?php
session_start();
include '../config/db.php';
include 'admin_auth.php';

require_role(['Super Admin']);

if (!isset($_GET['id'])) {
    header("Location: manage_admins.php");
    exit();
}

$admin_id = $_GET['id'];

if ($admin_id == $_SESSION['admin_id']) {
    header("Location: manage_admins.php");
    exit();
}

$sql = "DELETE FROM admins WHERE admin_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $admin_id);
mysqli_stmt_execute($stmt);

header("Location: manage_admins.php");
exit();
?>