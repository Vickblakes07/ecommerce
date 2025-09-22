<?php

include('connection.php');

$stmt = $conn->prepare("SELECT * FROM products WHERE product_category='glasses' LIMIT 4");

$stmt->execute();

$glasses_products = $stmt->get_result();//[]

?>