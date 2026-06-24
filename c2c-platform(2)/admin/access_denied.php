<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Access Denied</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-page dark-auth">
    <div class="auth-card">
        <h1>Access Denied</h1>
        <p>You do not have permission to access this admin section.</p>

        <a href="dashboard.php" class="checkout-btn">
            Back to Dashboard
        </a>
    </div>
</div>

</body>
</html>