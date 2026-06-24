<?php

$timeout_duration = 1800; // 30 minutes

if (isset($_SESSION['last_activity'])) {

    if ((time() - $_SESSION['last_activity']) > $timeout_duration) {

        $redirect = "/c2c-platform(2)/index.php";

        if (isset($_SESSION['admin_id'])) {
            $redirect = "/c2c-platform(2)/admin/admin_login.php";
        }

        session_unset();
        session_destroy();

        header("Location: " . $redirect);
        exit();
    }
}

$_SESSION['last_activity'] = time();
?>