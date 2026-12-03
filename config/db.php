<?php
// Database connection (MySQLi). Defaults match a local XAMPP install.
// Override with environment variables if your setup differs.
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$name = getenv('DB_NAME') ?: 'ins_kino';

$conn = new mysqli($host, $user, $pass, $name);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
