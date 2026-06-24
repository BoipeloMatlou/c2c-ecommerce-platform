<?php
session_start();
include '../config/db.php';
include 'admin_auth.php';

require_role(['Super Admin']);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin_name = trim($_POST['admin_name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role_id = $_POST['role_id'];

    $sql = "INSERT INTO admins (admin_name, email, password, role)
            VALUES (?, ?, ?, 'Admin')";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $admin_name, $email, $password);

    if (mysqli_stmt_execute($stmt)) {
        $new_admin_id = mysqli_insert_id($conn);

        $role_sql = "INSERT INTO admin_roles (admin_id, role_id)
                     VALUES (?, ?)";

        $role_stmt = mysqli_prepare($conn, $role_sql);
        mysqli_stmt_bind_param($role_stmt, "ii", $new_admin_id, $role_id);
        mysqli_stmt_execute($role_stmt);

        $message = "Admin created successfully.";
    } else {
        $message = "Failed to create admin. Email may already exist.";
    }
}

$admins_sql = "SELECT admins.admin_id, admins.admin_name, admins.email, roles.role_name
               FROM admins
               LEFT JOIN admin_roles ON admins.admin_id = admin_roles.admin_id
               LEFT JOIN roles ON admin_roles.role_id = roles.role_id
               ORDER BY admins.admin_id DESC";

$admins_result = mysqli_query($conn, $admins_sql);

$roles_result = mysqli_query($conn, "SELECT * FROM roles ORDER BY role_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Admins</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-page">

    <aside class="seller-sidebar">
        <h2>C2C Admin</h2>

        <a href="dashboard.php">Dashboard</a>
        <a href="manage_buyers.php">Manage Buyers</a>
        <a href="manage_sellers.php">Manage Sellers</a>
        <a href="manage_products.php">Manage Products</a>
        <a href="manage_orders.php">Manage Orders</a>
        <a href="manage_claims.php">Claims & Refunds</a>
        <a href="manage_admins.php" class="active">Manage Admins</a>
        <a href="admin_logout.php">Logout</a>
    </aside>

    <main class="dashboard-content">
        <h1>Manage Admins</h1>
        <p>Create and manage admin accounts using role-based access control.</p>

        <?php if (!empty($message)): ?>
            <div class="dashboard-message">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="form-card">
            <h2>Create New Admin</h2>

            <form method="POST">
                <label>Admin Name</label>
                <input type="text" name="admin_name" required>

                <label>Email Address</label>
                <input type="email" name="email" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <label>Role</label>
                <select name="role_id" required>
                    <option value="">Select role</option>

                    <?php while ($role = mysqli_fetch_assoc($roles_result)): ?>
                        <option value="<?php echo $role['role_id']; ?>">
                            <?php echo htmlspecialchars($role['role_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <button type="submit">Create Admin</button>
            </form>
        </div>

        <h2 style="margin-top: 40px;">Existing Admins</h2>

        <div class="orders-list">
            <?php while ($admin = mysqli_fetch_assoc($admins_result)): ?>

                <div class="order-card">
                    <div>
                        <h2><?php echo htmlspecialchars($admin['admin_name']); ?></h2>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($admin['email']); ?></p>
                        <p><strong>Role:</strong> <?php echo htmlspecialchars($admin['role_name']); ?></p>
                    </div>

                    <div class="admin-action-stack">
                        <?php if ($admin['admin_id'] != $_SESSION['admin_id']): ?>
                            <a 
                                href="delete_admin.php?id=<?php echo $admin['admin_id']; ?>" 
                                class="order-btn danger-btn"
                                onclick="return confirm('Delete this admin account?');"
                            >
                                Delete Admin
                            </a>
                        <?php else: ?>
                            <p>This is your account.</p>
                        <?php endif; ?>
                    </div>
                </div>

            <?php endwhile; ?>
        </div>

    </main>

</div>

</body>
</html>