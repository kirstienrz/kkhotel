<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "kk_hotel";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
