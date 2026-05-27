<?php

session_start();

include("../config/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check if user logged in
    if (!isset($_SESSION['user_id'])) {
        die("Please login first");
    }

    $user_id = $_SESSION['user_id'];

    // Get total amount
    $total_amount = $_POST['total_amount'];

    // Insert into orders table
    $sql = "INSERT INTO orders(user_id, total_amount, order_status)
            VALUES('$user_id', '$total_amount', 'Pending')";

    if (mysqli_query($conn, $sql)) {

        $order_id = mysqli_insert_id($conn);

        echo "Order placed successfully. Order ID: " . $order_id;

    } else {

        echo "Error: " . mysqli_error($conn);
    }
}

?>