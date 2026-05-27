<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "smart_ecommerce";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set character set (important for special characters)
$conn->set_charset("utf8mb4");

// Connection ready
// You can uncomment for testing:
// echo "Database connected successfully";

?>