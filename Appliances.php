<?php
// Get product data from URL if set
$productName = isset($_GET['product']) ? htmlspecialchars($_GET['product']) : '';
$productPrice = isset($_GET['price']) ? htmlspecialchars($_GET['price']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Appliances – Flipkart Clone</title>
  <style>
    /* Reset & basics */
    * {
      margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    body {
      background: #f9fafb;
      color: #222;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    a {
      text-decoration: none;
      color: inherit;
    }

    /* Header */
    header {
      background: #2874f0;
      color: white;
      padding: 15px 30px;
      display: flex;
      align-items: center;
      gap: 25px;
      flex-wrap: wrap;
    }
    .logo {
      font-size: 28px;
      font-weight: 700;
      letter-spacing: 1.1px;
      user-select: none;
    }
    header input[type="text"] {
      flex: 1 1 300px;
      padding: 10px 15px;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      transition: box-shadow 0.3s;
    }
    header input[type="text"]:focus {
      outline: none;
      box-shadow: 0 0 8px rgba(255, 255, 255, 0.7);
      background-color: #e7f0ff;
    }
    nav {
      display: flex;
      gap: 20px;
      font-weight: 600;
    }
    nav a {
      color: white;
      font-size: 15px;
      padding: 6px 10px;
      border-radius: 4px;
      transition: background-color 0.3s;
    }
    nav a:hover {
      background-color: rgba(255, 255, 255, 0.25);
    }

    /* Banner */
    .banner {
      margin: 25px auto;
      max-width: 1200px;
      height: 300px;
      border-radius: 12px;
      background: url('https://source.unsplash.com/1200x400/?appliances,kitchen') no-repeat center/cover;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 36px;
      font-weight: 700;
      text-shadow: 0 4px 10px rgba(0, 0, 0, 0.6);
      user-select: none;
    }

    /* Categories (if needed in future) */
    .categories {
      display: flex;
      justify-content: center;
      gap: 20px;
      padding: 12px 0;
      background: white;
      max-width: 1200px;
      margin: 0 auto;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      user-select: none;
    }
    .categories div {
      padding: 10px 16px;
      cursor: pointer;
      font-size: 15px;
      color: #444;
      border-radius: 6px;
      transition: background-color 0.3s;
    }
    .categories div:hover {
      background: #f0f0f0;
    }

    /* Main content */
    main {
      max-width: 1200px;
      margin: 35px auto 60px;
      padding: 0 20px;
      flex-grow: 1;
    }

    /* Titles */
    h2 {
      margin-bottom: 28px;
      font-size: 28px;
      color: #222;
      font-weight: 700;
      user-select: none;
    }

    /* Product Grid */
       .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 24px;
      max-width: 1200px;
      margin: 0 auto;
    }
    .product {
      background: white;
      border-radius: 12px;
      padding: 18px 15px 25px;
      box-shadow: 0 6px 14px rgba(50, 50, 93, 0.05);
      transition: box-shadow 0.25s ease, transform 0.25s ease;
      text-align: center;
      display: flex;
      flex-direction: column;
      user-select: none;
    }
    .product:hover {
      box-shadow: 0 10px 30px rgba(50, 50, 93, 0.1);
      transform: translateY(-6px);
    }
    .product img {
      max-width: 100%;
      height: 160px;
      object-fit: contain;
      margin-bottom: 15px;
      border-radius: 10px;
    }
    .product h3 {
      font-size: 18px;
      color: #333;
      margin-bottom: 8px;
      flex-grow: 1;
    }
    .product p {
      font-size: 16px;
      font-weight: 700;
      color: #2e7d32;
      margin-bottom: 14px;
    }
    .order-btn {
      background-color: #2874f0;
      color: white;
      padding: 10px 22px;
      border-radius: 30px;
      font-size: 14.5px;
      font-weight: 600;
      transition: background-color 0.3s, box-shadow 0.3s;
      box-shadow: 0 4px 10px rgba(40,116,240,0.4);
      user-select: none;
    }
    .order-btn:hover {
      background-color: #185abc;
      box-shadow: 0 6px 14px rgba(24, 90, 188, 0.6);
    }

    /* Cart container */
    .cart-container {
      max-width: 600px;
      margin: 40px auto 0;
      background: white;
      padding: 35px 30px;
      border-radius: 14px;
      box-shadow: 0 8px 18px rgba(40, 116, 240, 0.12);
      text-align: center;
      user-select: none;
    }
    .cart-container h1 {
      margin-bottom: 32px;
      font-size: 32px;
      color: #2874f0;
      font-weight: 700;
    }
    .cart-product img {
      width: 100%;
      max-height: 280px;
      object-fit: contain;
      border-radius: 14px;
      margin-bottom: 25px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.07);
    }
    .cart-product h3 {
      font-size: 24px;
      margin-bottom: 20px;
      font-weight: 700;
      color: #222;
    }
    .cart-product p {
      font-size: 20px;
      font-weight: 700;
      color: #2e7d32;
      margin-bottom: 35px;
    }
    .back-btn {
      display: inline-block;
      padding: 14px 38px;
      background: #2874f0;
      color: white;
      border-radius: 50px;
      font-weight: 700;
      font-size: 17px;
      box-shadow: 0 6px 14px rgba(40, 116, 240, 0.5);
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
      user-select: none;
    }
    .back-btn:hover {
      background: #185abc;
      box-shadow: 0 8px 20px rgba(24, 90, 188, 0.6);
    }

    /* Footer */
    footer {
      background: white;
      padding: 20px 0;
      text-align: center;
      font-size: 14px;
      color: #2874f0;
      font-weight: 600;
      user-select: none;
      box-shadow: inset 0 1px 0 rgba(0,0,0,0.05);
    }

    /* Responsive tweaks */
    @media (max-width: 600px) {
      header {
        flex-direction: column;
        gap: 15px;
      }
      .banner {
        font-size: 24px;
        height: 220px;
      }
      .product-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      }
      .product img {
        height: 120px;
      }
      .cart-container {
        padding: 25px 20px;
      }
    }
  </style>
</head>
<body>

<header>
  <div class="logo">Flipkart</div>
  <input type="text" placeholder="Search for products, brands and more" />
  <nav>
    <a href="#">Login</a>
    <a href="#">Cart</a>
    <a href="#">More</a>
  </nav>
</header>

<div class="banner">Big Savings on Appliances</div>

<main>
<?php if ($productName && $productPrice): ?>
  <!-- Show cart detail -->
  <div class="cart-container">
    <h1>Your Cart</h1>
    <div class="cart-product">
      <?php
      $images = [
        'LG 260L Refrigerator' => 'images/Appliances/GL-I292RPZX-Refrigerators-Front-View-D-01.avif',
        'Samsung 7kg Washing Machine' => 'images/Appliances/71a8akl5+LL.jpg',
        'IFB Microwave Oven' => 'images/Appliances/6_bc36e610-ce3f-4d5a-b669-243626f4921a_1024x1024.webp',
        'Voltas 1.5 Ton AC' => 'images/Appliances/41jNjA3yygL.jpg',
        'Philips Mixer Grinder' => 'images/Appliances/hl7704-00-black-philips-original-imahcnf2uzrg439m.webp',
        'Prestige Induction Cooktop' => 'images/Appliances/6736-41999-IMG1.webp',
        'Eureka Forbes Vacuum Cleaner' => 'images/Appliances/1_49.webp',
        'Bajaj Electric Kettle' => 'images/Appliances/images.jpg',
        'Crompton Water Heater' => 'images/Appliances/Arno-Neo-Slider_1_4_1.webp',
        'Dyson Air Purifier' => 'images/Appliances/07_pop_cools_you_panel_HP07_800x450.jpg',
      ];
      
      $imgSrc = $images[$productName] ?? '';
      ?>
      <?php if ($imgSrc): ?>
        <img src="<?php echo $imgSrc; ?>" alt="<?php echo $productName; ?>" />
      <?php else: ?>
        <p><em>No image available</em></p>
      <?php endif; ?>
      <h3><?php echo $productName; ?></h3>
      <p>Price: ₹<?php echo number_format((float)$productPrice, 2); ?></p>
      <a href="cart3.php" class="back-btn">Order Now</a>
    </div>
  </div>
<?php else: ?>
  <!-- Show product list -->
  <h2>Top 10 Appliances</h2>
  <div class="product-grid">
    <div class="product">
      <img src="images/Appliances/GL-I292RPZX-Refrigerators-Front-View-D-01.avif" alt="LG 260L Refrigerator" />
      <h3>LG 260L Refrigerator</h3>
      <p>₹22,499</p>
      <a class="order-btn" href="?product=LG%20260L%20Refrigerator&price=22499">Order Now</a>
    </div>
    <div class="product">
      <img src="images/Appliances/71a8akl5+LL.jpg" alt="Samsung 7kg Washing Machine" />
      <h3>Samsung 7kg Washing Machine</h3>
      <p>₹18,999</p>
      <a class="order-btn" href="?product=Samsung%207kg%20Washing%20Machine&price=18999">Order Now</a>
    </div>
    <div class="product">
      <img src="images/Appliances/6_bc36e610-ce3f-4d5a-b669-243626f4921a_1024x1024.webp" alt="IFB Microwave Oven" />
      <h3>IFB Microwave Oven</h3>
      <p>₹7,499</p>
      <a class="order-btn" href="?product=IFB%20Microwave%20Oven&price=7499">Order Now</a>
    </div>
    <div class="product">
      <img src="images/Appliances/41jNjA3yygL.jpg" alt="Voltas 1.5 Ton AC" />
      <h3>Voltas 1.5 Ton AC</h3>
      <p>₹32,499</p>
      <a class="order-btn" href="?product=Voltas%201.5%20Ton%20AC&price=32499">Order Now</a>
    </div>
    <div class="product">
      <img src="images/Appliances/hl7704-00-black-philips-original-imahcnf2uzrg439m.webp" alt="Philips Mixer Grinder" />
      <h3>Philips Mixer Grinder</h3>
      <p>₹2,299</p>
      <a class="order-btn" href="?product=Philips%20Mixer%20Grinder&price=2299">Order Now</a>
    </div>
    <div class="product">
      <img src="images/Appliances/6736-41999-IMG1.webp" alt="Prestige Induction Cooktop" />
      <h3>Prestige Induction Cooktop</h3>
      <p>₹1,899</p>
      <a class="order-btn" href="?product=Prestige%20Induction%20Cooktop&price=1899">Order Now</a>
    </div>
    <div class="product">
      <img src="images/Appliances/1_49.webp" alt="Eureka Forbes Vacuum Cleaner" />
      <h3>Eureka Forbes Vacuum Cleaner</h3>
      <p>₹4,499</p>
      <a class="order-btn" href="?product=Eureka%20Forbes%20Vacuum%20Cleaner&price=4499">Order Now</a>
    </div>
    <div class="product">
      <img src="images/Appliances/images.jpg" alt="Bajaj Electric Kettle" />
      <h3>Bajaj Electric Kettle</h3>
      <p>₹999</p>
      <a class="order-btn" href="?product=Bajaj%20Electric%20Kettle&price=999">Order Now</a>
    </div>
    <div class="product">
      <img src="images/Appliances/Arno-Neo-Slider_1_4_1.webp" alt="Crompton Water Heater" />
      <h3>Crompton Water Heater</h3>
      <p>₹3,499</p>
      <a class="order-btn" href="?product=Crompton%20Water%20Heater&price=3499">Order Now</a>
    </div>
    <div class="product">
      <img src="images/Appliances/07_pop_cools_you_panel_HP07_800x450.jpg" alt="Dyson Air Purifier" />
      <h3>Dyson Air Purifier</h3>
      <p>₹27,999</p>
      <a class="order-btn" href="?product=Dyson%20Air%20Purifier&price=27999">Order Now</a>
    </div>
  </div>
<?php endif; ?>
</main>

<footer>
  © 2025 Flipkart Clone | Designed by You
</footer>

</body>
</html>
