<?php
session_start();
include '../config/db.php';
include 'admin_auth.php';

require_role(['Super Admin', 'Admin']);

$sql = "SELECT * FROM sellers ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Sellers</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-page">
    <aside class="seller-sidebar">
        <h2>C2C Admin</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_buyers.php">Manage Buyers</a>
        <a href="manage_sellers.php" class="active">Manage Sellers</a>
        <a href="manage_products.php">Manage Products</a>
        <a href="manage_orders.php">Manage Orders</a>
        <a href="manage_claims.php">Claims & Refunds</a>

        <?php if ($_SESSION['admin_role'] == 'Super Admin'): ?>
            <a href="manage_admins.php">Manage Admins</a>
        <?php endif; ?>

        <a href="admin_logout.php">Logout</a>
    </aside>

    <main class="dashboard-content">
        <h1>Manage Sellers</h1>
        <p>View registered seller accounts.</p>

        <div class="orders-list">
            <?php while ($seller = mysqli_fetch_assoc($result)): ?>
                <div class="order-card">
                    <div>
                        <h2><?php echo htmlspecialchars($seller['seller_name']); ?></h2>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($seller['email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($seller['phone']); ?></p>
                        <p><strong>Joined:</strong> <?php echo $seller['created_at']; ?></p>
<div class="admin-action-stack">
    <a 
        href="delete_seller.php?id=<?php echo $seller['seller_id']; ?>" 
        class="order-btn danger-btn"
        onclick="return confirm('Delete this seller account and their products? This cannot be undone.');"
    >
        Delete Seller
    </a>
</div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </main>
</div>

</body>
</html>