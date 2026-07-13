<?php
require  'config.php';
header("Content-Type: application/json");

$sql = "SELECT id, name, price, image FROM products ORDER BY id DESC";
$result = $conn->query($sql);

$products = [];

while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode($products);
?>
