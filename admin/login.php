<?php
require 'config.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $login = trim($_POST['login']);
  $password = $_POST['password'];


  if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
        $query = "SELECT id, username, password FROM users WHERE email = ?";
    } else {
        $query = "SELECT id, username, password FROM users WHERE username = ?";
  }

  $stmt = $conn->prepare($query);
  $stmt->bind_param("s", $login);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $username, $hashedPassword);
        $stmt->fetch();                                         //     امن ضد هجمات ال sql injection

        if (password_verify($password, $hashedPassword)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;

            // مجلد المستخدم
            header("Location: admin/index.php");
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
  <title>Register Merchant</title>
  <link rel="stylesheet" href="store.css">
</head>
<body>
  <div class="container">
    <h2>Log In</h2>
    <form id="registerForm" action="login.php" method="POST">

      <label for="email">Email Address or userName</label>
      <input type="text" id="email" name="login" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>

      <div class="error" id="errorMsg"></div>
      <button type="submit" id="mybutton" >Login</button>
    </form>
  </div>
  <script src="store.js"></script>
</body>
</html>



