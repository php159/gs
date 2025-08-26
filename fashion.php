<?php
// Fashion product list
$products = [
  ['name' => "Men's Casual Shirt", 'price' => 799, 'img' => 'images/fashion/81Kd7bcYg+L._UY350_.jpg', 'alt' => "Men's Casual Shirt"],
  ['name' => "Women's Summer Dress", 'price' => 1299, 'img' => 'images/fashion/buy womens.jpg', 'alt' => "Women's Summer Dress"],
  ['name' => "Unisex Sneakers", 'price' => 2499, 'img' => 'images/fashion/download (1).jpg', 'alt' => "Unisex Sneakers"],
  ['name' => "Men's Jeans", 'price' => 1599, 'img' => 'images/fashion/91E69wClQ4L._UY1100_.jpg', 'alt' => "Men's Jeans"],
  ['name' => "Leather Handbag", 'price' => 1999, 'img' => 'images/fashion/download.jpg', 'alt' => "Leather Handbag"],
  ['name' => "Smartwatch", 'price' => 2999, 'img' => 'images/fashion/download (2).jpg', 'alt' => "Smartwatch"],
  ['name' => "Formal Trousers", 'price' => 999, 'img' => 'images/fashion/51Mv4zFf7-L._UY1100_.jpg', 'alt' => "Formal Trousers"],
  ['name' => "Sports Cap", 'price' => 499, 'img' => 'images/fashion/PM010211-9.jpg', 'alt' => "Sports Cap"],
  ['name' => "Sunglasses", 'price' => 799, 'img' => 'images/fashion/51wwVl2r-WL.jpg', 'alt' => "Sunglasses"],
  ['name' => "Women's Heels", 'price' => 1699, 'img' => 'images/fashion/w3shv_512.webp', 'alt' => "Women's Heels"],
];

$productIndex = isset($_GET['product']) ? (int)$_GET['product'] : null;
$showCart = ($productIndex !== null && isset($products[$productIndex]));
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Fashion - Flipkart Clone</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f9;
      color: #333;
    }

    header {
      background: #2874f0;
      color: #fff;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .logo {
      font-size: 28px;
      font-weight: bold;
    }

    header input {
      flex: 1;
      max-width: 400px;
      padding: 10px;
      margin: 10px;
      border-radius: 5px;
      border: none;
      outline: none;
    }

    nav {
      display: flex;
      gap: 15px;
    }

    nav a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      padding: 8px 12px;
      border-radius: 4px;
      transition: background 0.3s;
    }

    nav a:hover {
      background-color: rgba(255,255,255,0.2);
    }

    .banner {
      height: 350px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 36px;
      font-weight: bold;
      background: url('https://source.unsplash.com/1200x400/?fashion') center center/cover no-repeat;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
    }

    main {
      padding: 50px 20px;
      max-width: 1200px;
      margin: auto;
    }

    h2 {
      text-align: center;
      font-size: 30px;
      margin-bottom: 30px;
      color: #444;
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
      gap: 25px;
    }

    .product {
      background: #fff;
      padding: 18px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
      transition: 0.3s ease;
    }

    .product:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    .product img {
      width: 100%;
      height: 180px;
      object-fit: contain;
      border-radius: 10px;
      margin-bottom: 12px;
    }

    .product h3 {
      font-size: 17px;
      margin-bottom: 8px;
    }

    .product p {
      color: #2e7d32;
      font-weight: bold;
      font-size: 16px;
    }

    .order-btn {
      display: inline-block;
      margin-top: 12px;
      padding: 8px 18px;
      background: linear-gradient(to right, #2874f0, #0059c1);
      color: white;
      border-radius: 20px;
      text-decoration: none;
      font-size: 14px;
      font-weight: bold;
      transition: 0.3s ease;
    }

    .order-btn:hover {
      transform: scale(1.05);
      background: linear-gradient(to right, #1c5dbd, #003f9e);
    }

    .cart-container {
      background: white;
      max-width: 500px;
      margin: 60px auto;
      padding: 35px;
      border-radius: 14px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      text-align: center;
    }

    .cart-container img {
      width: 100%;
      height: 280px;
      object-fit: contain;
      border-radius: 12px;
      margin-bottom: 20px;
    }

    .cart-container h2 {
      margin-bottom: 10px;
      color: #333;
    }

    .cart-container p {
      font-size: 18px;
      color: #2e7d32;
      margin-bottom: 12px;
    }

    .back-btn {
      display: inline-block;
      margin-top: 10px;
      background: #2874f0;
      color: white;
      padding: 12px 24px;
      font-size: 14px;
      font-weight: bold;
      text-decoration: none;
      border-radius: 30px;
      transition: background 0.3s ease;
    }

    .back-btn:hover {
      background: #1c5dbd;
    }

    footer {
      text-align: center;
      background-color: #172337;
      color: white;
      padding: 30px 20px;
      font-size: 14px;
      margin-top: 50px;
    }

    @media (max-width: 768px) {
      header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }
      header input {
        width: 100%;
      }
      .banner {
        font-size: 24px;
        height: 220px;
      }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <div class="logo">Flipkart</div>
    <input type="text" placeholder="Search for fashion, brands and more" />
    <nav>
      <a href="#">Login</a>
      <a href="#">Cart</a>
      <a href="#">More</a>
    </nav>
  </header>

  <?php if ($showCart): ?>
    <div class="cart-container">
      <h2>✅ Added to Cart</h2>
      <img src="<?= htmlspecialchars($products[$productIndex]['img']); ?>" alt="<?= htmlspecialchars($products[$productIndex]['alt']); ?>" />
      <p><strong><?= htmlspecialchars($products[$productIndex]['name']); ?></strong></p>
      <p>Price: ₹<?= number_format($products[$productIndex]['price']); ?></p>
      <p>Thank you for your order!</p>
      <a href="cart2.php" class="back-btn">🛒 Continue Shopping</a>
    </div>
  <?php else: ?>
    <div class="banner">👗 Trending Fashion Deals 👟</div>

    <main>
      <h2>🔥 Top 10 Fashion Picks</h2>
      <div class="product-grid">
        <?php foreach ($products as $index => $p): ?>
          <div class="product">
            <img src="<?= htmlspecialchars($p['img']); ?>" alt="<?= htmlspecialchars($p['alt']); ?>" />
            <h3><?= htmlspecialchars($p['name']); ?></h3>
            <p>₹<?= number_format($p['price']); ?></p>
            <a href="?product=<?= $index ?>" class="order-btn">Order Now</a>
          </div>
        <?php endforeach; ?>
      </div>
    </main>
  <?php endif; ?>

  <footer>
    <p>© 2025 Flipkart Clone | Designed with ❤️</p>
  </footer>

</body>
</html>
