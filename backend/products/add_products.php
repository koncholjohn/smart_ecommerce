<?php

include("../config/database.php");

// get form data
$name = $_POST['name'];
$price = $_POST['price'];

// image upload
$imageName = time() . "_" . $_FILES['image']['name'];
$tmpName = $_FILES['image']['tmp_name'];

$uploadPath = "../../assets/images/" . $imageName;

if (move_uploaded_file($tmpName, $uploadPath)) {

    // INSERT USING YOUR REAL COLUMN NAMES
    $sql = "INSERT INTO products 
            (product_name, product_price, product_image)
            VALUES 
            ('$name', '$price', '$imageName')";

    if (mysqli_query($conn, $sql)) {
        echo "Product added successfully";
    } else {
        echo "Database error: " . mysqli_error($conn);
    }

} else {
    echo "Image upload failed";
}

?>