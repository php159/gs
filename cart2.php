<?php
session_start();

// Add product to cart
if (isset($_GET['product'], $_GET['price'])) {
    $product = [
        'name'  => urldecode($_GET['product']),
        'price' => intval($_GET['price']),
    ];
    $_SESSION['cart'][] = $product;
    header("Location: cart2.php");
    exit;
}

// Clear cart
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    unset($_SESSION['cart']);
    header("Location: cart2.php");
    exit;
}

// Payment handling
$payment_done = false;
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['pay_now'])) {
    $payment_done = true;
    unset($_SESSION['cart']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Shopping Cart | Flipkart Clone</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root {
      --primary-color: #2874f0;
      --accent-color: #28a745;
      --danger-color: #dc3545;
      --text-dark: #333;
      --text-light: #666;
      --bg-light: #f9f9f9;
      --white: #fff;
      --shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: var(--bg-light);
      color: var(--text-dark);
      padding: 30px 20px;
    }

    h1, h2, h3 {
      text-align: center;
      margin-bottom: 25px;
    }

    .products-container,
    .cart {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
    }

    .product,
    .cart-item {
      background: var(--white);
      padding: 20px;
      border-radius: 10px;
      width: 220px;
      box-shadow: var(--shadow);
      text-align: center;
      position: relative;
      transition: transform 0.2s ease;
    }

    .product:hover {
      transform: translateY(-5px);
    }

    .product img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      margin-bottom: 10px;
      border-radius: 6px;
    }

    .order-btn,
    button {
      display: inline-block;
      background-color: var(--accent-color);
      color: var(--white);
      border: none;
      padding: 10px 15px;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 10px;
      text-decoration: none;
      font-weight: bold;
    }

    .order-btn:hover,
    button:hover {
      background-color: #1e7e34;
    }

    .clear-btn {
      background-color: var(--danger-color);
    }

    .clear-btn:hover {
      background-color: #bd2130;
    }

    .discount-badge {
      position: absolute;
      top: 10px;
      left: 10px;
      background: #ff4d4d;
      color: white;
      font-size: 12px;
      padding: 4px 8px;
      border-radius: 4px;
    }

    .cart-header {
      margin-top: 40px;
      font-size: 1.5em;
      font-weight: bold;
    }

    .cart-item p {
      font-weight: 500;
    }

    .total {
      text-align: center;
      margin-top: 20px;
      font-size: 1.3em;
    }

    .payment-form {
      max-width: 400px;
      margin: 40px auto;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: var(--shadow);
    }

    .payment-form input {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .payment-form button {
      background-color: var(--primary-color);
      padding: 12px;
    }

    .payment-form button:hover {
      background-color: #0e5bd1;
    }

    .message {
      text-align: center;
      color: green;
      font-size: 1.2em;
      font-weight: bold;
      margin-top: 30px;
    }

    @media (max-width: 600px) {
      .product, .cart-item {
        width: 100%;
      }
    }
  </style>
</head>
<body>

  <h1>🛍️ Fashion Products</h1>

  <div class="products-container">
    <?php
    $products = [
      [ 'name' => "Men's Casual Shirt", 'price' => 799, 'img' => 'images/fashion/81Kd7bcYg+L._UY350_.jpg' ],
      [ 'name' => "Women's Summer Dress", 'price' => 1299, 'img' => 'images/fashion/buy womens.jpg' ],
      [ 'name' => "Unisex Sneakers", 'price' => 2499, 'img' => 'images/fashion/download (1).jpg' ],
      [ 'name' => "Men's Jeans", 'price' => 1599, 'img' => 'images/fashion/91E69wClQ4L._UY1100_.jpg' ],
      [ 'name' => "Leather Handbag", 'price' => 1999, 'img' => 'images/fashion/download.jpg' ],
      [ 'name' => "Smartwatch", 'price' => 2999, 'img' => 'images/fashion/download (2).jpg' ],
      [ 'name' => "Formal Trousers", 'price' => 999, 'img' => 'images/fashion/51Mv4zFf7-L._UY1100_.jpg' ],
      [ 'name' => "Sports Cap", 'price' => 499, 'img' => 'images/fashion/PM010211-9.jpg' ],
      [ 'name' => "Sunglasses", 'price' => 799, 'img' => 'images/fashion/51wwVl2r-WL.jpg' ],
      [ 'name' => "Women's Heels", 'price' => 1699, 'img' => 'images/fashion/w3shv_512.webp' ]
    ];

    foreach ($products as $item):
      $encodedName = urlencode($item['name']);
    ?>
      <div class="product">
        <span class="discount-badge">20% OFF</span>
        <img src="<?= htmlspecialchars($item['img']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
        <h4><?= htmlspecialchars($item['name']) ?></h4>
        <p>₹<?= number_format($item['price']) ?></p>
        <a class="order-btn" href="?product=<?= $encodedName ?>&price=<?= $item['price'] ?>">Add to Cart</a>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="cart-header">🛒 Items in Your Cart</div>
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
      <p style="width: 100%; text-align:center;">Your cart is currently empty.</p>
    <?php endif; ?>
  </div>

  <?php if (!empty($_SESSION['cart'])): ?>
    <div class="total">Total: ₹<?= number_format($total) ?></div>
    <div style="text-align: center; margin-top: 10px;">
      <a href="?action=clear"><button class="clear-btn">Clear Cart</button></a>
    </div>

    <div class="payment-form">
      <h3>💳 Checkout</h3>
      <form method="post" action="">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="text" name="cardnumber" placeholder="Card Number" required>
        <input type="text" name="expiry" placeholder="Expiry (MM/YY)" required>
        <input type="text" name="cvv" placeholder="CVV" required>
        <button type="submit" name="pay_now">Pay ₹<?= number_format($total) ?></button>
      </form>
    </div>
  <?php endif; ?>

  <?php if ($payment_done): ?>
    <div class="message">✅ Payment Successful! Thank you for shopping with us.</div>
  <?php endif; ?>

</body>
</html>
