<?php
require 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['productname'];
    $description = $_POST['productdescription'];
    $price = $_POST['productprice'];
    $vendor_id = $_SESSION['user_id']; // نحصل على رقم التاجر من الجلسة

    // التحقق من وجود المنتج بنفس الاسم لنفس التاجر
    $check = $conn->prepare("SELECT id FROM products WHERE name = ? AND vendor_id = ?");
    $check->bind_param('si', $name, $vendor_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo 'المنتج موجود مسبقًا';
    } else {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, vendor_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssdi", $name, $description, $price, $vendor_id); // ssdi = string, string, double, int

        if ($stmt->execute()) {
            echo "تم إضافة المنتج بنجاح";
            header("Location: index.php");
            exit();
        } else {
            echo "حدث خطأ أثناء الإضافة: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="store.css">
    <title> Add products</title>
</head>
<body>
    <div class="container">
    <h2>Add product</h2>
    <form action="product.php" method="POST" id="registerForm">
        <input type="text" name="productname" placeholder="product name" required><br>
        <input type="text" name="productdescription" placeholder="product description" required><br>
        <input type="number" name="productprice" placeholder="product price" required><br>
        <button type="submit" id="mybutton">Add product</button>
    </form>
    </div>
</body>
</html>
