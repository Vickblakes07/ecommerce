<?php

include('connection.php');

$stmt = $conn->prepare("SELECT * FROM products WHERE product_category='samples' LIMIT 4");

$stmt->execute();

$samples_products = $stmt->get_result();//[]

?>