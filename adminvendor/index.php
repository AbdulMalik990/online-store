
<?php
session_start();
require 'config.php';


if (!isset($_SESSION['user_id'])) {

  die("<p style='color:red; text-align:center;'> .يجب تسجيل الدخول أولاً.</p>");
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT storename, email, Bitcoin FROM vendors WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$vendorId = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM products WHERE vendor_id = $vendorId");
$bit = $conn->query("SELECT storename,Bitcoin FROM vendors WHERE id = " . $_SESSION['user_id']);
$bitcoin = $bit->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dark Store</title>
  <link rel="stylesheet" href="store.css">
    <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: #fff;
      color: #111;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 40px;
      border-bottom: 1px solid #eee;
      position: relative;
    }

    .logo {
      font-size: 24px;
      font-weight: 700;
    }

    .menu-icon {
      display: block;
      font-size: 28px;
      cursor: pointer;
      z-index: 1001;
    }

    nav {
      display: none;
      flex-direction: column;
      position: absolute;
      top: 27px;
      right: 0;
      width: 18%;
      background-color: rgba(241, 241, 241, 0.968);
      padding: 7px 0;
      border-top: 1px solid #eee;
      border-radius: 40px;
      z-index: 1000;
    }

    nav.active {
      display: flex;
    }

    nav a {
      padding: 10px;
      text-align: center;
      text-decoration: none;
      color: #111;
      font-weight: 500;
    }

    @media (min-width: 769px) {
      .menu-icon {
        display: block;
      }

      nav {
        display: none;
      }

      nav.active {
        display: flex;
      }
    }
    .dropdown {
      position: absolute;
      top: 180px;
      right: 20px;
      background-color: rgba(241, 241, 241, 0.968);
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 15px;
      width: 250px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      display: none;
      z-index: 1000;
    }
    .dropdown p {
      margin: 10px 0;
    }
    .account-btn {
      cursor: pointer;
      background: none;
      border: none;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">Dark Store</div>
     <div class="menu-icon" id="menu-toggle">☰</div> 
    <nav id="nav-list">
      <a href="index.php">Home</a>
      <a href="#">Shop</a>
      <a href="product.php">Add product</a>
      <button class="account-btn" onclick="toggleDropdown()">MyAccount</button>
    </nav>
  </header>
  
    <div class="dropdown" id="accountDropdown">
    <p><strong>Storename:</strong> <?= $user['storename'] ?></p>
    <p><strong>Email:</strong> <?= $user['email'] ?></p>
    <p><strong>Bitcoin:</strong> <?= $user['Bitcoin'] ?></p>
    <form action="logout.php" method="post">
      <button type="submit">Logout</button>
    </form>
  </div>

    <section class="section">
    <div class="section-header">
      <h2><?= $bitcoin['storename'] ?></h2>
      <h2>Bitcoin: <?= $bitcoin['Bitcoin'] ?></h2>
      <h2>Popular Products</h2>
    </div>
    <div class="products">
    <?php while($row = $result->fetch_assoc()): ?>
    <div class="product">
      <img src="img/51+jzdipHpL._AC_UY327_QL65_.jpg" alt="<?= $row['name'] ?>">
      <p><strong><?= $row['name'] ?></strong></p>
      <p><?= $row['description'] ?></p>
      <p>السعر:$<?= number_format($row['price'], 2) ?></p>
    </div>
  <?php endwhile; ?>
    </div>
    </section>
  <script>
const menuToggle = document.getElementById('menu-toggle');
const navList = document.getElementById('nav-list');

    menuToggle.addEventListener('click', () => {
      navList.classList.toggle('active');
    });

    function toggleDropdown() {
      const dropdown = document.getElementById('accountDropdown');
      dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }

  </script>
  <script src="store.js"></script>
</body>
</html>




