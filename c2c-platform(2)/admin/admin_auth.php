<?php

function require_admin_login()
{
    if (!isset($_SESSION['admin_id'])) {
        header("Location: admin_login.php");
        exit();
    }
}

function require_role($allowed_roles)
{
    require_admin_login();

    if (!isset($_SESSION['admin_role'])) {
        header("Location: admin_login.php");
        exit();
    }

    if (!in_array($_SESSION['admin_role'], $allowed_roles)) {
        header("Location: access_denied.php");
        exit();
    }
}
?>