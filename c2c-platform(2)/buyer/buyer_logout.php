<?php
session_start();

unset($_SESSION['buyer_id']);
unset($_SESSION['buyer_name']);

header("Location: ../index.php");
exit();
?>