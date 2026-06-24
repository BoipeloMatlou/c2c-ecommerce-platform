<nav class="navbar-top">
    <a href="/c2c-platform(2)/index.php">
        <img src="/c2c-platform(2)/assets/media/IIII.svg" class="logo" alt="C2C Marketplace Logo">
    </a>

    <ul>

        <li><a href="#">Help</a></li>
        <li class="separator">|</li>

        <li><a href="/c2c-platform(2)/buyer/buyer_register.php">Join Us</a></li>
        <li class="separator">|</li>

        <?php if (isset($_SESSION['buyer_id'])): ?>

            <li><a href="/c2c-platform(2)/buyer/buyer_dashboard.php">Account</a></li>
            <li class="separator">|</li>
            <li><a href="/c2c-platform(2)/buyer/buyer_logout.php">Logout</a></li>

        <?php elseif (isset($_SESSION['seller_id'])): ?>

            <li><a href="/c2c-platform(2)/seller/seller_dashboard.php">Seller Dashboard</a></li>
            <li class="separator">|</li>
            <li><a href="/c2c-platform(2)/seller/seller_logout.php">Logout</a></li>

        <?php else: ?>

            <li><a href="/c2c-platform(2)/buyer/buyer_login.php">Sign In</a></li>

        <?php endif; ?>
    </ul>
</nav>