<?php
require 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
        $query = "SELECT id, storename, password FROM vendors WHERE email = ?";
    } else {
        $query = "SELECT id, storename, password FROM vendors WHERE storename = ?";
    }

    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $storename, $storedPassword);
        $stmt->fetch();

        if ($password === $storedPassword) {
            $_SESSION['user_id'] = $id;
            $_SESSION['storename'] = $storename;
            header("Location: adminvendor/index.php");
            exit();
        } else {
            echo "<p style='color:red;'>كلمة المرور غير صحيحة.</p>";
        }
    } else {
        echo "<p style='color:red;'>البريد أو اسم المستخدم غير موجود.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log In</title>
  <link rel="stylesheet" href="store.css">
</head>
<body>
  <header>
    <div class="logo">Dark Store</div>
  </header>
  <div class="container">
    <h2>Log In</h2>
    <form id="registerForm" action="loginvendor.php" method="POST">
      <label for="email">Email Address or StoreName</label>
      <input type="text" id="email" name="login" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>

      <div class="error" id="errorMsg"></div>
      <button type="submit" id="mybutton">Login</button>
    </form>
  </div>
  <script src="store.js"></script>
</body>
</html>
