<?php
$product = isset($_GET['product']) ? htmlspecialchars($_GET['product']) : null;
$price   = isset($_GET['price']) ? htmlspecialchars($_GET['price']) : null;
$img     = isset($_GET['img']) ? htmlspecialchars($_GET['img']) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Flipkart Clone – Grocery</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to bottom, #f3f4f7, #e9ebef);
      color: #333;
      line-height: 1.6;
    }

    header {
      background: linear-gradient(to right, #2874f0, #004fc1);
      color: white;
      padding: 16px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .logo {
      font-size: 26px;
      font-weight: bold;
    }

    header input[type="text"] {
      padding: 10px;
      flex: 1;
      margin: 10px 20px;
      border-radius: 8px;
      border: none;
      font-size: 15px;
    }

    nav a {
      margin-left: 20px;
      text-decoration: none;
      color: white;
      font-weight: 500;
    }

    .banner {
      height: 320px;
      background: url('https://source.unsplash.com/1200x400/?grocery,market') center/cover no-repeat;
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      font-size: 36px;
      font-weight: bold;
      text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
    }

    main {
      max-width: 1200px;
      margin: auto;
      padding: 40px 20px;
    }

    h2 {
      font-size: 30px;
      text-align: center;
      margin-bottom: 40px;
      color: #222;
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 30px;
    }

    .product {
      background: #f7f8fa;
      border-radius: 15px;
      padding: 20px;
      text-align: center;
      box-shadow: 6px 6px 12px #d1d9e6, -6px -6px 12px #ffffff;
      transition: all 0.3s ease;
    }

    .product:hover {
      transform: translateY(-6px);
      box-shadow: 8px 8px 20px #cbd3e0, -8px -8px 20px #ffffff;
    }

    .product img {
      width: 100%;
      height: 180px;
      object-fit: contain;
      margin-bottom: 15px;
      border-radius: 12px;
    }

    .product h3 {
      font-size: 17px;
      margin: 10px 0;
    }

    .product p {
      font-size: 16px;
      font-weight: bold;
      color: #2e7d32;
    }

    .order-btn {
      display: inline-block;
      margin-top: 12px;
      padding: 10px 20px;
      background: linear-gradient(to right, #2874f0, #0052cc);
      color: white;
      text-decoration: none;
      border-radius: 25px;
      font-weight: 500;
      font-size: 14px;
      transition: background 0.3s;
    }

    .order-btn:hover {
      background: linear-gradient(to right, #1f5ecb, #003b9f);
    }

    .cart-container {
      max-width: 500px;
      margin: 60px auto;
      padding: 30px;
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.08);
      text-align: center;
    }

    .cart-container h1 {
      font-size: 26px;
      margin-bottom: 20px;
      color: #2874f0;
    }

    .cart-container img {
      width: 100%;
      max-height: 240px;
      object-fit: contain;
      border-radius: 14px;
      margin-bottom: 20px;
    }

    .cart-container p {
      font-size: 18px;
      margin: 12px 0;
    }

    .btn-back {
      display: inline-block;
      padding: 10px 25px;
      background: linear-gradient(to right, #2874f0, #0052cc);
      color: white;
      text-decoration: none;
      border-radius: 25px;
      font-size: 16px;
      transition: background 0.3s;
    }

    .btn-back:hover {
      background: linear-gradient(to right, #1c5dbd, #003aa5);
    }

    footer {
      text-align: center;
      background-color: #172337;
      color: white;
      padding: 30px 20px;
      font-size: 14px;
      margin-top: 60px;
    }

    @media (max-width: 768px) {
      header { flex-direction: column; align-items: flex-start; }
      header input[type="text"] { width: 100%; margin: 10px 0; }
    }
  </style>
</head>
<body>

<header>
  <div class="logo">Flipkart</div>
  <input type="text" placeholder="Search groceries, brands and more..." />
  
</header>

<div class="banner">🛒 Fresh Groceries Delivered</div>

<main>
  <?php if ($product && $price): ?>
    <div class="cart-container">
      <h1>🧺 Your Cart</h1>
      <?php if ($img): ?>
        <img src="<?= $img ?>" alt="<?= $product ?>" />
      <?php endif; ?>
      <p><strong>Product:</strong> <?= $product ?></p>
      <p><strong>Price:</strong> ₹<?= number_format((float)$price, 2) ?></p>
      <a href="cart5.php" class="btn-back">✅ Order Now</a>
    </div>
  <?php else: ?>
    <h2>✨ Today's Best Grocery Deals</h2>
    <div class="product-grid">
      <?php
        $products = [
          ["Aashirvaad Atta 5kg", 279, "images/Grocery/126903_12-aashirvaad-atta-whole-wheat.webp"],
          ["India Gate Basmati Rice 5kg", 1054, "images/Grocery/basmati-rice---india-gate-classic-795987_l.jpg"],
          ["Fortune Sunflower Oil 1L", 130, "images/Grocery/40161771_6-fortune-sunflower-oil.webp"],
          ["Tata Salt 1kg", 28, "images/Grocery/614mm2hYHyL.jpg"],
          ["Parle-G Biscuits 800g", 60, "images/Grocery/71bufOt9zAL._UF1000,1000_QL80_.jpg"],
          ["Amul Butter 500g", 265, "images/Grocery/104864_8-amul-butter-pasteurised.webp"],
          ["Tata Tea Gold 1kg", 490, "images/Grocery/61aEofIpOLL._UF350,350_QL80_.jpg"],
          ["Maggi Noodles 12 Pack", 130, "images/Grocery/51C48Rbwr9L.jpg"],
          ["Good Day Cookies 200g", 30, "images/Grocery/40025055_5-britannia-good-day-pista-badam-cookies.webp"],
          ["Kissan Jam 500g", 110, "images/Grocery/51Z9MT2DLuL.jpg"]
        ];

        foreach ($products as $p):
          $url = "grocery.php?product=" . urlencode($p[0]) . "&price={$p[1]}&img=" . urlencode($p[2]);
      ?>
        <div class="product">
          <img src="<?= $p[2] ?>" alt="<?= $p[0] ?>" />
          <h3><?= $p[0] ?></h3>
          <p>₹<?= number_format($p[1]) ?></p>
          <a class="order-btn" href="<?= $url ?>">Order Now</a>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

<footer>
  &copy; 2025 Flipkart Grocery Clone | Designed by You with ❤️
</footer>

</body>
</html>
