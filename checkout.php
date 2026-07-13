<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $confirm = $_POST['confirmpassword'];
  $storename = $_POST['storename'];
  $Bitcoin = $_POST['Bitcoin'];
  $description = $_POST['description'];

  if ($password !== $confirm) {
    echo "كلمتا المرور غير متطابقتين.";
    exit();
  }

  $check = $conn->prepare("SELECT id FROM vendors WHERE email = ?");
  $check->bind_param("s", $email);
  $check->execute();
  $check->store_result();
  

  if ($check->num_rows > 0) {
    echo "البريد الإلكتروني مستخدم مسبقًا.";
  } else {
    $stmt = $conn->prepare("INSERT INTO vendors ( storename, email, password, Bitcoin, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $storename, $email, $password, $Bitcoin,  $description);

    if ($stmt->execute()) {
      echo "تم إنشاء الحساب بنجاح.";
      header("Location: loginvendor.php");
      exit();

    } else {
      echo "حدث خطأ أثناء التسجيل.";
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
  <title>Checkout - Bitcoin Payment</title>
</head>
<body>
  <header>
    <div class="logo">Dark Store</div>
  </header>
  <div class="container">
    <h2>Merchant Registration</h2>
    <form id="registerForm" action="checkout.php" method="POST">
      <label for="storeName">store Name</label>
      <input type="text" id="storeName" name="storename" required>

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>

      <label for="confirmPassword">Confirm Password</label>
      <input type="password" id="confirmPassword" name="confirmpassword" required>

      <label for="BitcoinAddress">Bitcoin Address</label>
      <input type="text" id="storeName" name="Bitcoin" required>

      <label for="description">Description</label>
      <input type="text" id="discription" name="description" >
    
      <div class="error" id="errorMsg"></div>
      <button type="submit" id="mybutton" >Create Merchant Account</button>
</form>
    <a href="index.html" class="back-link">Back to Home</a>
  </div>
  <script src="store.js"></script>
</body>
</html>
