<?php
session_start();
include '../config/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM sellers WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) == 1)
    {
        $seller = mysqli_fetch_assoc($result);

        if(password_verify($password, $seller['password']))
        {
            $_SESSION['seller_id'] = $seller['seller_id'];
            $_SESSION['seller_name'] = $seller['seller_name'];

            header("Location: seller_dashboard.php");
            exit();
        }
        else
        {
            $message = "Incorrect password.";
        }
    }
    else
    {
        $message = "No seller account found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Login</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-page dark-auth">

    <div class="auth-card">

        <h1>Seller Login</h1>

        <p>
            Sign in to manage your products and sales.
        </p>

        <?php if(!empty($message)): ?>

            <div class="message">
                <?php echo $message; ?>
            </div>

        <?php endif; ?>

        <?php if(isset($_GET['registered'])): ?>

            <div class="success-message">
                Account created successfully. Please login.
            </div>

        <?php endif; ?>

        <form method="POST">

            <label>Email Address</label>
            <input
                type="email"
                name="email"
                required
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                required
            >

	<div class="forgot-password">
    	    <a href="forgot_password.php">
        	Forgot Password?
    	    </a>
	</div>

            <button type="submit">
                Login
            </button>

        </form>

        <p class="auth-link">

            Don't have a seller account?

            <a href="seller_register.php">
                Register here
            </a>

        </p>

    </div>

</div>

</body>
</html>