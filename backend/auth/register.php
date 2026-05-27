<?php

include("../config/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Encrypt password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(fullname, email, password)
            VALUES('$fullname', '$email', '$hashedPassword')";

    if (mysqli_query($conn, $sql)) {

        echo "Registration Successful";
    } else {

        echo "Database Error: " . mysqli_error($conn);
    }
} else {

    echo "Invalid Request";
}
