<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form id="productForm" method="POST" action="add.php">
  <input type="text" name="name" placeholder="Product Name" required>
  <input type="number" step="0.01" name="price" placeholder="Price" required>
  <input type="file" name="image" accept="image/*" required>
  <button type="submit">Add Product</button>
</form>
</body>
</html>

<?php
// File: /api/products/add.php
require 'config.php';
header("Content-Type: application/json");

// السماح فقط بطلبات POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["error" => "Only POST allowed"]);
    exit;
}

// التأكد من وجود البيانات المطلوبة
if (!isset($_POST['name'], $_POST['price']) || !isset($_FILES['image'])) {
    echo json_encode(["error" => "Missing required fields"]);
    exit;
}

$name = $_POST['name'];
$price = $_POST['price'];

// معالجة رفع الصورة
$imageName = $_FILES['image']['name'];
$tmpName   = $_FILES['image']['tmp_name'];
$uploadDir = '../../uploads/products/';
$imagePath = uniqid() . '_' . basename($imageName);
$targetPath = $uploadDir . $imagePath;

// تأكد من أن مجلد الصور موجود
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (move_uploaded_file($tmpName, $targetPath)) {
    // حفظ المنتج في قاعدة البيانات
    $stmt = $conn->prepare("INSERT INTO products (name, price, image) VALUES (?, ?, ?)");
    $stmt->bind_param("sds", $name, $price, $imagePath);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "id" => $stmt->insert_id]);
    } else {
        echo json_encode(["error" => "Database error"]);
    }

} else {
    echo json_encode(["error" => "Failed to upload image"]);
}
?>

