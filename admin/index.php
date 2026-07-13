<?php
session_start();
require 'config.php';


if (!isset($_SESSION['user_id'])) {

  die("<p style='color:red; text-align:center;'> .يجب تسجيل الدخول أولاً.</p>");
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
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
      top: 140px;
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
      <button class="account-btn" onclick="toggleDropdown()">MyAccount</button>
    </nav>
  </header>
  
    <div class="dropdown" id="accountDropdown">
    <p><strong>Username:</strong> <?= $user['username'] ?></p>
    <p><strong>Email:</strong> <?= $user['email'] ?></p>
    <form action="logout.php" method="post">
      <button type="submit">Logout</button>
    </form>
  </div>
  <section class="hero">
    <div class="hero-content">
      <h1>Hello <?= $user['username'] ?>!!</h1>
      <h1>Discover Your Dream Home<br>Delivered to Your Doorstep</h1>
      <button id="mybutton">Shop Now</button>
    </div>
  </section>

  <section class="section">
    <div class="section-header">
      <h2>Popular Products</h2>
      <div class="view-all"><button onclick="toggledrop()">View All Products</button></div>
    </div>
    <div id="dropdown">
    <div class="products">
      <div class="product">
        <img src="img/71gWHqmvaZL._AC_UY327_QL65_.jpg" alt="Lamp">
        <p>HP Victus 15 i5 Gaming Laptop | 15.6" FHD 144Hz | Intel Core i5-12450H | NVIDIA GeForce RTX 3050 | 
          32GB RAM 1TB SSD | Backlit KB | HDMI | Wi-Fi 6 | Windows 11 Home | ADATA 512GB External SSD Bundle</p>
      </div>
      <div class="product">
        <img src="img/CE_Holiday24_1272_BRS-Carousel-Tile-MOB-DT__486x693_EN.jpg" alt="Vase">
        <p>acer Nitro V Gaming Laptop | Intel Core i5-13420H Processor | NVIDIA GeForce RTX 4050 Laptop GPU | 
          15.6" FHD IPS 144Hz Display | 8GB DDR5 | 512GB Gen 4 SSD | WiFi 6 | Backlit KB | ANV15-51-51H9 </p>
      </div>
      <div class="product">
        <img src="img/CE_Holiday24_1273_BRS-Carousel-Tile-MOB-DT__486x693_EN.jpg" alt="Plant">
        <p>ASUS ROG Strix G16 Gaming Laptop, 165Hz Display, NVIDIA® GeForce RTX™ 4060,
           Intel Core i7-13650HX, 16GB DDR5, 1TB PCIe Gen4 SSD, Wi-Fi 6E, Windows 11, G614JV-AS74 </p>
      </div>
      <div class="product">
        <img src="img/CE_Holiday24_1274_BRS-Carousel-Tile-MOB-DT__486x693_EN.jpg" alt="Plant">
        <p>Skytech Gaming Nebula Gaming PC Desktop – AMD Ryzen 5 5600X 3.7 GHz, NVIDIA RTX 4060 Ti,
           1TB NVME SSD, 16GB DDR4 RAM 3200, 600W Gold PSU, 11AC Wi-Fi, Windows 11 Home 64-bit,Black </p>
      </div>
      <div class="product">
        <img src="img/71gfWwWhd4L._AC_UY327_FMwebp_QL65_.webp" alt="Plant">
        <p>HP - Victus 15.6" Full HD 144Hz Gaming Laptop - Intel Core i5-13420H - 8GB Memory - NVIDIA GeForce
           RTX 3050-512GB SSD - Performance Blue </p>
      </div>
      <div class="product">
        <img src="img/61QdADvG1QL._AC_UY327_QL65_.jpg" alt="Plant">
        <p>ASUS ROG Strix G17 Gaming Laptop, 17.3" 144 Hz FHD IPS, NVIDIA GeForce RTX 3060, AMD Ryzen 7 4800H,
           RGB Keyboard, VR-Ready, WiFi6, Bluetooth 5.1, USB-C, HDMI, Win 10, Gray (32GB RAM | 2TB PCIe SSD) </p>
      </div>
            <div class="product">
        <img src="img/71-PZaUOOjL._AC_UY327_QL65_.jpg" alt="Plant">
        <p>acer Predator Helios Neo 14 Laptop | 14.5" QHD+ 2560 x 1600 120Hz ComfyView | Unlock AI Experiences |
           Intel Core Ultra 7 Processor 155H | NVIDIA GeForce RTX 4070 | 16GB LPDDR5X | 1TB SSD </p>
      </div>
      <div class="product">
        <img src="img/710iD7qfthL._AC_UY327_QL65_.jpg" alt="Plant">
        <p>HP Victus 15 Gaming Laptop 15.6" FHD IPS 144Hz AMD Hexa-Core Zen 4 Ryzen 5 8645HS (Beats i7-11800H)
           32GB RAM 1TB SSD GeForce RTX 4050 Graphic Backlit USB-C Win11 Black + HDMI Cable</p>
      </div>
      <div class="product">
        <img src="img/41uVxCJvRtL._AC_UY327_QL65_.jpg" alt="Plant">
        <p>Wireless Game Controller for PS4/PC/Android/iOS, Bluetooth Gamepad with Turbo,
           Dual Vibration, 6-Axis Motion, Macro Programming, Long Battery Life,
           Compatible with PS4 Games on PS5 (White) </p>
      </div>
      <div class="product">
        <img src="img/71PjCSUrC5L._AC_UY327_QL65_.jpg" alt="Plant">
        <p>acer Nitro V 15 Gaming Laptop 15.6" FHD IPS 144Hz Intel Octa-core i5-13420H 32GB RAM 1TB
           SSD GeForce RTX 4050 Backlit USB-C Win11Pro w/ICP Accessory </p>
      </div> 
      <div class="product">
        <img src="img/61mnzyl2iWL._AC_UY327_QL65_.jpg" alt="Plant">
        <p>8Bitdo Ultimate 2.4g Wireless Controller With Charging Dock, 2.4g Controller for PC,
           Android, Steam Deck & iPhone, iPad, macOS and Apple TV (Pastel Pink) </p>
      </div>
      <div class="product">
        <img src="img/81obPsMhewL._AC_UY327_QL65_.jpg" alt="Plant">
        <p>HP Victus 15.6 inch FHD 144Hz Gaming Laptop Intel Core i5-13420H NVIDIA GeForce RTX 
          4050 6GB - 16GB DDR4 512GB SSD Mica Silver (2024) </p>
      </div>
    </div>
    </div>


  </section>
    <section class="section">
    <div class="section-header">
      <h2>Electronic</h2>
      <div class="view-all"><button onclick="droptoggle()">View All Products</button></div>
    </div>
    <div id="dropdo">
    <div class="products">
      <div class="product">
        <img src="img/71caECtKs3L._AC_UY327_QL65_.jpg" alt="Plant">
        <p>Hyperkin Trooper 2 Premium USB Game Controller for PC, Mac, Linux </p>
      </div>
      <div class="product">
        <img src="img/71kmtMkd+OL._AC_UY327_QL65_.jpg" alt="Plant">
        <p></p>Razer Wolverine Ultimate Officially Licensed Xbox One Controller:
         6 Remappable Buttons and Triggers - Interchangeable Thumbsticks and D-Pad - For PC,
         Xbox One, Xbox Series X & S - Black 
      </div>    
      <div class="product">
        <img src="img/71Mgx8dQA1L._AC_UY327_QL65_.jpg" alt="Plant">
        <p>8Bitdo Sn30 Pro USB Wired Gamepad for Switch, Windows & Raspberry Pi(Gray Edition) </p>
      </div>
      <div class="product">
        <img src="img/51+jzdipHpL._AC_UY327_QL65_.jpg" alt="Plant">
        <p>HP Victus 15.6" Full HD 144Hz Gaming Laptop | AMD Ryzen 5 7535HS | NVIDIA GeForce RTX 2050 |
           8GB RAM DDR5| 512GB SSD | Backlit | Windows 11 Home | Bundle with 64GB USB Flash Drive, Mica Silver </p>
      </div>
      <div class="product">
        <img src="img/812Lzq2Bf5L._AC_UY327_QL65_.jpg" alt="Plant">
        <p>Wireless Switch Pro Controller - Compatible with Nitendo Switch/OLED/Lite,
           1200mAh Rechargeable Switch Controllers with 8 Colors LED & Cool Nebula Design,
           Wake Up, Turbo, Vibration, Motion Control </p>
      </div>
      <div class="product">
        <img src="img/71vf5d7U1QL._AC_UY327_QL65_.jpg" alt="Plant">
        <p>HP Victus 15 Gaming Laptop | 15.6" FHD IPS Anti-Glare 144Hz | Intel 8-core i5-12450H (>i7-11800H) |
           16GB DDR4 512GB SSD | GeForce RTX 3050 | Backlit B&O Fast Charging Win11Pro w/DLCA Accessory </p>
      </div>  
      <div class="product">
        <img src="img/71cZs6fmSfL._AC_UY327_QL65_.jpg" alt="Plant">
        <p>HP Victus 15.6" Full HD 144Hz Gaming Laptop, Intel Core i5-12450H,32GB RAM,1TB PCIe SSD, 
          NVIDIA GeForce RTX 3050, Wi-Fi 6, Backlit Keyboard,Windows 11 Pro, Performance Blue</p>
      </div>
      <div class="product">
        <img src="img/81kKfnnHeuL._AC_UY327_QL65_.jpg" alt="Plant">
        <p>Razer Wolverine Ultimate Officially Licensed Xbox One Controller:
           6 Remappable Buttons and Triggers - Interchangeable Thumbsticks and D-Pad - For PC
           , Xbox One, Xbox Series X & S - Black </p>
      </div>          
    </div>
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


    function toggledrop(){
    const drop = document.getElementById("dropdown");
    drop.style.display = drop.style.display === 'block' ? 'none' : 'block';
    }
    function droptoggle(){
    const drop = document.getElementById("dropdo");
    drop.style.display = drop.style.display === 'block' ? 'none' : 'block';
    }
  </script>
  <script src="store.js"></script>
</body>
</html>




