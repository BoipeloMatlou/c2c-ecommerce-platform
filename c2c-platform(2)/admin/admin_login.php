<?php
session_start();
include '../config/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {

            $role_sql = "SELECT roles.role_name
                         FROM admin_roles
                         INNER JOIN roles ON admin_roles.role_id = roles.role_id
                         WHERE admin_roles.admin_id = ?";

            $role_stmt = mysqli_prepare($conn, $role_sql);
            mysqli_stmt_bind_param($role_stmt, "i", $admin['admin_id']);
            mysqli_stmt_execute($role_stmt);

            $role_result = mysqli_stmt_get_result($role_stmt);

            if (mysqli_num_rows($role_result) == 1) {
                $role = mysqli_fetch_assoc($role_result);

                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['admin_name'] = $admin['admin_name'];
                $_SESSION['admin_role'] = $role['role_name'];

                header("Location: dashboard.php");
                exit();
            } else {
                $message = "Admin role not assigned. Contact Super Admin.";
            }

        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "No admin account found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-page dark-auth">
    <div class="auth-card">
        <h1>Admin Login</h1>
        <p>Access the C2C Marketplace admin portal.</p>

        <?php if (!empty($message)): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Email Address</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login As Admin</button>
        </form>
    </div>
</div>

</body>
</html>