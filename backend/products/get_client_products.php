<?php

include("../config/database.php");

// client sees ONLY products (you can filter later if needed)
$sql = "SELECT * FROM products";

$result = mysqli_query($conn, $sql);

$products = [];

while($row = mysqli_fetch_assoc($result)){
    $products[] = $row;
}

echo json_encode($products);

?>