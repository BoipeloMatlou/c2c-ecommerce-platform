<?php

$host = "localhost";
$username = "root";
$password = "cumlaude1233*@edu";
$database = "c2c_platform_dp";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>