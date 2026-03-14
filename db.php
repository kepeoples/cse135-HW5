<?php
$host = "localhost";
$user = "analytics_user";
$password = "StrongPass123!";
$db = "analytics_db";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Database connection failed.");
}
?>
