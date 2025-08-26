<?php
session_start();

// 1. Add to cart
if (isset($_GET['product'], $_GET['price'])) {
    $product = [
        'name'  => urldecode($_GET['product']),
        'price' => intval($_GET['price']),
    ];
    $_SESSION['cart'][] = $product;
    header("Location: cart5.php");
    exit;
}

// 2. Clear cart
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    unset($_SESSION['cart']);
    header("Location: cart5.php");
    exit;
}

// 3. Payment simulation
$payment_done = false;
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['pay_now'])) {
    $payment_done = true;
    unset($_SESSION['cart']);
}

// Product list
$products = [
    ['name' => 'Aashirvaad Atta 5kg', 'price' => 279, 'orig' => 349, 'img' => 'images/Grocery/126903_12-aashirvaad-atta-whole-wheat.webp'],
    ['name' => 'India Gate Basmati Rice 5kg', 'price' => 1054, 'orig' => 1300, 'img' => 'images/Grocery/basmati-rice---india-gate-classic-795987_l.jpg'],
    ['name' => 'Fortune Sunflower Oil 1L', 'price' => 130, 'orig' => 160, 'img' => 'images/Grocery/40161771_6-fortune-sunflower-oil.webp'],
    ['name' => 'Tata Salt 1kg', 'price' => 28, 'orig' => 35, 'img' => 'images/Grocery/614mm2hYHyL.jpg'],
    ['name' => 'Parle-G Biscuits 800g', 'price' => 60, 'orig' => 75, 'img' => 'images/Grocery/71bufOt9zAL._UF1000,1000_QL80_.jpg'],
    ['name' => 'Amul Butter 500g', 'price' => 265, 'orig' => 300, 'img' => 'images/Grocery/104864_8-amul-butter-pasteurised.webp'],
    ['name' => 'Tata Tea Gold 1kg', 'price' => 490, 'orig' => 550, 'img' => 'images/Grocery/61aEofIpOLL._UF350,350_QL80_.jpg'],
    ['name' => 'Maggi Noodles 12 Pack', 'price' => 130, 'orig' => 150, 'img' => 'images/Grocery/51C48Rbwr9L.jpg'],
    ['name' => 'Good Day Cookies 200g', 'price' => 30, 'orig' => 40, 'img' => 'images/Grocery/40025055_5-britannia-good-day-pista-badam-cookies.webp'],
    ['name' => 'Kissan Jam 500g', 'price' => 110, 'orig' => 140, 'img' => 'images/Grocery/51Z9MT2DLuL.jpg']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>🛒 Cart - Flipkart Grocery</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f8f9fa;
      padding: 30px;
      color: #333;
    }

    h1, h2, h3 {
      text-align: center;
    }

    .products-container,
    .cart {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 25px;
      max-width: 1200px;
      margin: 20px auto;
    }

    .product, .cart-item {
      background: white;
      border-radius: 14px;
      padding: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      text-align: center;
      position: relative;
      transition: transform 0.3s;
    }

    .product:hover {
      transform: translateY(-5px);
    }

    .product img {
      max-width: 100%;
      height: 160px;
      object-fit: contain;
      border-radius: 10px;
      margin-bottom: 15px;
    }

    .product h3 {
      font-size: 16px;
      margin: 10px 0;
    }

    .product p {
      margin: 5px 0;
      font-size: 15px;
    }

    .original-price {
      text-decoration: line-through;
      color: #999;
      margin-right: 8px;
    }

    .order-btn {
      display: inline-block;
      background: linear-gradient(to right, #28a745, #218838);
      color: white;
      padding: 10px 20px;
      border-radius: 25px;
      text-decoration: none;
      font-size: 14px;
      transition: background 0.3s;
    }

    .order-btn:hover {
      background: linear-gradient(to right, #218838, #19692c);
    }

    .discount-badge {
      position: absolute;
      top: 10px;
      left: 10px;
      background: #ff4d4d;
      color: white;
      padding: 4px 8px;
      border-radius: 8px;
      font-size: 12px;
    }

    .cart-header {
      margin-top: 40px;
      font-size: 24px;
    }

    .cart-item h4 {
      margin: 10px 0 5px;
      font-size: 16px;
    }

    .payment-form {
      max-width: 400px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 14px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .payment-form input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .payment-form button {
      background-color: #007bff;
      color: white;
      border: none;
      padding: 12px;
      width: 100%;
      border-radius: 25px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .payment-form button:hover {
      background-color: #0056b3;
    }

    .message {
      text-align: center;
      color: green;
      font-weight: bold;
      margin-top: 20px;
      font-size: 18px;
    }

    .clear-btn {
      background-color: #dc3545;
      border: none;
      padding: 10px 20px;
      color: white;
      border-radius: 25px;
      font-size: 14px;
      cursor: pointer;
      margin-top: 10px;
    }

    .total-section {
      text-align: center;
      margin-top: 30px;
    }
  </style>
</head>
<body>

  <h1>🛍️ Grocery Deals</h1>

  <!-- Product List -->
  <div class="products-container">
    <?php foreach ($products as $p): ?>
      <?php $encoded = urlencode($p['name']); ?>
      <div class="product">
        <span class="discount-badge">20% OFF</span>
        <img src="<?= htmlspecialchars($p['img']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" />
        <h3><?= htmlspecialchars($p['name']) ?></h3>
        <p><span class="original-price">₹<?= number_format($p['orig']) ?></span>₹<?= number_format($p['price']) ?></p>
        <a class="order-btn" href="cart5.php?product=<?= $encoded ?>&price=<?= $p['price'] ?>">Order Now</a>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Cart -->
  <h2 class="cart-header">🧺 Your Cart</h2>
  <div class="cart">
    <?php
      $total = 0;
      if (!empty($_SESSION['cart'])):
        foreach ($_SESSION['cart'] as $item):
          $total += $item['price'];
    ?>
      <div class="cart-item">
        <h4><?= htmlspecialchars($item['name']) ?></h4>
        <p>₹<?= number_format($item['price']) ?></p>
      </div>
    <?php endforeach; else: ?>
      <p style="grid-column: 1 / -1; text-align:center;">Your cart is empty.</p>
    <?php endif; ?>
  </div>

  <?php if (!empty($_SESSION['cart'])): ?>
    <div class="total-section">
      <h3>Total: ₹<?= number_format($total) ?></h3>
      <a href="cart5.php?action=clear"><button class="clear-btn">🗑 Clear Cart</button></a>
    </div>

    <!-- Payment -->
    <div class="payment-form">
      <h3>💳 Payment Details</h3>
      <form method="post">
        <input type="text" name="fullname" placeholder="Full Name" required />
        <input type="text" name="cardnumber" placeholder="Card Number (1234 5678 9012 3456)" required />
        <input type="text" name="expiry" placeholder="Expiry Date (MM/YY)" required />
        <input type="text" name="cvv" placeholder="CVV" required />
        <button type="submit" name="pay_now">Pay ₹<?= number_format($total) ?></button>
      </form>
    </div>
  <?php endif; ?>

  <?php if ($payment_done): ?>
    <div class="message">✅ Payment Successful! Your order is being prepared.</div>
  <?php endif; ?>

</body>
</html>
