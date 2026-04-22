<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "login_system";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("<script>alert('Connection Failed.')</script>");
}
?>
