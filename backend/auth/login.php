<?php
session_start();
require_once("../config/database.php");

// Show errors during development (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Only process POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "Invalid request method.";
    exit;
}

// Validate input
if (!isset($_POST['email'], $_POST['password'])) {
    echo "Email and Password are required.";
    exit;
}

$email = trim($_POST['email']);
$password = trim($_POST['password']);

// Prevent SQL injection (basic protection)
$stmt = $conn->prepare("SELECT id, fullname, email, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Check if user exists
if ($result->num_rows === 0) {
    echo "User not found";
    exit;
}

$user = $result->fetch_assoc();

// Verify password (must match password_hash() used during registration)
if (!password_verify($password, $user['password'])) {
    echo "Invalid password";
    exit;
}

// Create session
$_SESSION['user_id'] = $user['id'];
$_SESSION['fullname'] = $user['fullname'];
$_SESSION['email'] = $user['email'];

// Redirect to frontend page after login
header("Location: http://localhost/smart_ecommerce/frontend/products.html");
exit;
?>