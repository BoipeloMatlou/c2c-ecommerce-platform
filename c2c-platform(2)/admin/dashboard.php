<?php
session_start();
include 'admin_auth.php';

require_admin_login();

$admin_name = $_SESSION['admin_name'];
$admin_role = $_SESSION['admin_role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-page">

    <aside class="seller-sidebar">
        <h2>C2C Admin</h2>

        <a href="dashboard.php" class="active">Dashboard</a>

        <?php if ($admin_role == 'Super Admin' || $admin_role == 'Admin'): ?>
            <a href="manage_buyers.php">Manage Buyers</a>
            <a href="manage_sellers.php">Manage Sellers</a>
            <a href="manage_products.php">Manage Products</a>
            <a href="manage_orders.php">Manage Orders</a>
        <?php endif; ?>

        <?php if ($admin_role == 'Super Admin' || $admin_role == 'Admin' || $admin_role == 'Support'): ?>
            <a href="manage_claims.php">Claims & Refunds</a>
        <?php endif; ?>

        <?php if ($admin_role == 'Super Admin'): ?>
            <a href="manage_admins.php">Manage Admins</a>
        <?php endif; ?>

        <a href="admin_logout.php">Logout</a>
    </aside>

    <main class="dashboard-content">
        <h1>Welcome, <?php echo htmlspecialchars($admin_name); ?></h1>
        <p>Role: <?php echo htmlspecialchars($admin_role); ?></p>

        <div class="dashboard-cards">

            <?php if ($admin_role == 'Super Admin' || $admin_role == 'Admin'): ?>

                <a href="manage_buyers.php" class="dashboard-card">
                    <h3>Manage Buyers</h3>
                    <p>View and manage buyer accounts.</p>
                </a>

                <a href="manage_sellers.php" class="dashboard-card">
                    <h3>Manage Sellers</h3>
                    <p>View and manage seller accounts.</p>
                </a>

                <a href="manage_products.php" class="dashboard-card">
                    <h3>Manage Products</h3>
                    <p>Moderate product listings.</p>
                </a>

                <a href="manage_orders.php" class="dashboard-card">
                    <h3>Manage Orders</h3>
                    <p>Track order and payment statuses.</p>
                </a>

            <?php endif; ?>

            <?php if ($admin_role == 'Super Admin' || $admin_role == 'Admin' || $admin_role == 'Support'): ?>

                <a href="manage_claims.php" class="dashboard-card">
                    <h3>Claims & Refunds</h3>
                    <p>Review disputes and refund requests.</p>
                </a>

            <?php endif; ?>

            <?php if ($admin_role == 'Super Admin'): ?>

                <a href="manage_admins.php" class="dashboard-card">
                    <h3>Manage Admins</h3>
                    <p>Create and manage admin accounts.</p>
                </a>

            <?php endif; ?>

        </div>
    </main>

</div>

</body>
</html>