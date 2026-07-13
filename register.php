
<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // استلام القيم من النموذج
  $username = $_POST['username'];
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $confirm = $_POST['confirmPassword'];

  if ($password !== $confirm) {
    echo "كلمتا المرور غير متطابقتين.";
    exit();
  }
  $password = password_hash($password, PASSWORD_DEFAULT);

  $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
  $check->bind_param("s", $email);
  $check->execute();
  $check->store_result();

  if ($check->num_rows > 0) {
    echo "البريد الإلكتروني مستخدم مسبقًا.";
  } else {
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'member')");
    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
      echo "تم إنشاء الحساب بنجاح.";
      header("Location: login.php");
      exit();

    } else {
      echo " خطأ أثناء التسجيل.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Merchant</title>
  <link rel="stylesheet" href="store.css">
</head>
<body>
  <div class="container">
    <h2>Sign Up</h2>
    <form id="registerForm" action="register.php" method="POST">
      <label for="userName">username</label>
      <input type="text" id="storeName" name="username" required>

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>

      <label for="confirmPassword">Confirm Password</label>
      <input type="password" id="confirmPassword" name="confirmPassword" required>

      <div class="error" id="errorMsg"></div>
      <button type="submit" id="mybutton" >Create Merchant Account</button>
    </form>
    <a href="index.html" class="back-link">Back to Home</a>
  </div>
  <script src="store.js"></script>
</body>
</html>



