<?php
session_start();

if (isset($_GET['product'], $_GET['price'])) {
    $product = [
        'name'  => urldecode($_GET['product']),
        'price' => intval($_GET['price']),
    ];
    $_SESSION['cart'][] = $product;
    header("Location: cart.php");
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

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
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Cart with Payment | Top Mobiles</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  /* Reset */
  * {
    box-sizing: border-box;
  }

  body {
    font-family: 'Poppins', sans-serif;
    background: #eef2f7;
    margin: 0; padding: 30px 20px;
    color: #333;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  h1, h2, h3, h4 {
    margin: 0 0 12px;
  }

  a {
    text-decoration: none;
  }

  /* Products Grid */
  .products-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 24px;
    width: 100%;
    max-width: 1200px;
  }

  .product {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    overflow: hidden;
    position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .product:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
  }

  .discount-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #e63946;
    color: white;
    font-weight: 600;
    font-size: 0.85rem;
    padding: 6px 12px;
    border-radius: 6px;
    letter-spacing: 0.05em;
    user-select: none;
  }

  .product img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
  }

  .product h3 {
    padding: 16px 16px 4px;
    font-weight: 600;
    color: #1d3557;
  }

  .product p {
    padding: 0 16px 16px;
    font-size: 1rem;
    color: #555;
  }

  .original-price {
    text-decoration: line-through;
    color: #a8a8a8;
    margin-right: 8px;
  }

  .order-btn {
    display: block;
    margin: 0 16px 16px;
    padding: 12px 0;
    background-color: #457b9d;
    color: white;
    font-weight: 600;
    border-radius: 30px;
    text-align: center;
    transition: background-color 0.25s ease, transform 0.2s ease;
  }
  .order-btn:hover {
    background-color: #1d3557;
    transform: scale(1.05);
  }

  /* Cart Section */
  .cart-header {
    font-size: 1.5rem;
    font-weight: 600;
    margin: 48px 0 20px;
    color: #1d3557;
    text-align: center;
  }

  .cart {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    justify-content: center;
    max-width: 800px;
    width: 100%;
  }

  .cart-item {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.05);
    width: 220px;
    padding: 18px 24px;
    text-align: center;
    font-weight: 600;
    color: #264653;
  }

  /* Total & Clear */
  .total {
    margin-top: 30px;
    font-size: 1.3rem;
    font-weight: 700;
    color: #2a9d8f;
  }

  .clear-btn {
    margin-top: 20px;
    padding: 12px 24px;
    border: none;
    border-radius: 30px;
    background-color: #e76f51;
    color: white;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  .clear-btn:hover {
    background-color: #d1492f;
  }

  /* Payment Form */
  .payment-form {
    background: white;
    max-width: 420px;
    width: 100%;
    padding: 28px 32px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.07);
    margin: 40px auto 0;
  }
  .payment-form h3 {
    text-align: center;
    color: #264653;
    margin-bottom: 28px;
    font-weight: 700;
  }

  .payment-form input {
    width: 100%;
    padding: 14px 18px;
    border: 1.8px solid #ddd;
    border-radius: 8px;
    margin-bottom: 16px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
  }
  .payment-form input:focus {
    outline: none;
    border-color: #2a9d8f;
    box-shadow: 0 0 6px rgba(42,157,143,0.4);
  }

  .payment-form button {
    width: 100%;
    padding: 14px 0;
    border: none;
    border-radius: 30px;
    background-color: #2a9d8f;
    color: white;
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  .payment-form button:hover {
    background-color: #1f7469;
  }

  /* Payment Success Message */
  .message {
    max-width: 400px;
    margin: 30px auto;
    padding: 18px 24px;
    background-color: #d4edda;
    color: #155724;
    border-radius: 14px;
    font-weight: 700;
    text-align: center;
    box-shadow: 0 6px 18px rgba(21,87,36,0.25);
  }

  /* Responsive tweaks */
  @media (max-width: 480px) {
    .product, .cart-item {
      width: 100%;
      max-width: 300px;
      margin: 0 auto;
    }
  }

</style>
</head>
<body>

  <!-- Products -->
  <div class="products-container">
    <?php
    $mobiles = [
      ['name'=>'iPhone 14','price'=>74999,'orig'=>93749,'img'=>'images/mobiles/iphone.jpg'],
      ['name'=>'Samsung Galaxy S22','price'=>62999,'orig'=>78749,'img'=>'images/mobiles/samsung s22.jpg'],
      ['name'=>'OnePlus 11R','price'=>39999,'orig'=>49999,'img'=>'images/mobiles/10r-black.png'],
      ['name'=>'Realme Narzo 60','price'=>14499,'orig'=>18124,'img'=>'images/mobiles/realme-narzo-60.jpg'],
      ['name'=>'Xiaomi Redmi Note 12','price'=>13499,'orig'=>16874,'img'=>'images/mobiles/redmi12.webp'],
      ['name'=>'Motorola Edge 40','price'=>26999,'orig'=>33749,'img'=>'images/mobiles/images.jpg'],
      ['name'=>'Vivo V27','price'=>32999,'orig'=>41249,'img'=>'images/mobiles/Vivo-v27-blue.jpg'],
      ['name'=>'iQOO Neo 7','price'=>27999,'orig'=>34999,'img'=>'images/mobiles/iqoo 12.jpg'],
      ['name'=>'POCO X5 Pro','price'=>20999,'orig'=>26249,'img'=>'images/mobiles/poco x5.avif'],
      ['name'=>'Infinix Zero 5G','price'=>12999,'orig'=>16249,'img'=>'images/mobiles/zero-40-5g.webp'],
    ];

    foreach ($mobiles as $m):
      $encodedName = urlencode($m['name']);
    ?>
      <div class="product">
        <span class="discount-badge">20% OFF</span>
        <img src="<?= $m['img'] ?>" alt="<?= htmlspecialchars($m['name']) ?>" />
        <h3><?= htmlspecialchars($m['name']) ?></h3>
        <p>
          <span class="original-price">₹<?= number_format($m['orig']) ?></span>
          ₹<?= number_format($m['price']) ?>
        </p>
        <a href="cart.php?product=<?= $encodedName ?>&price=<?= $m['price'] ?>" class="order-btn">Order Now</a>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Cart -->
  <h2 class="cart-header">🛍️ Your Cart</h2>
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
      <p style="width:100%; text-align:center; color:#666;">Your cart is empty.</p>
    <?php endif; ?>
  </div>

  <?php if (!empty($_SESSION['cart'])): ?>
    <div class="total">Total: ₹<?= number_format($total) ?></div>
    <button onclick="if(confirm('Clear cart?')) window.location='cart.php?action=clear'" class="clear-btn">Clear Cart</button>

    <!-- Payment Form -->
    <div class="payment-form">
      <h3>💳 Payment Details</h3>
      <form method="post" action="">
        <input type="text" name="fullname" placeholder="Full Name" required autocomplete="name" />
        <input type="text" name="cardnumber" placeholder="Card Number (Dummy)" required autocomplete="cc-number" pattern="\d{13,19}" title="Enter a valid card number" />
        <input type="text" name="expiry" placeholder="Expiry Date (MM/YY)" required pattern="(0[1-9]|1[0-2])\/?([0-9]{2})" title="MM/YY format" autocomplete="cc-exp" />
        <input type="text" name="cvv" placeholder="CVV" required pattern="\d{3,4}" title="3 or 4 digit CVV" autocomplete="cc-csc" />
        <button type="submit" name="pay_now">Pay ₹<?= number_format($total) ?></button>
      </form>
    </div>
  <?php endif; ?>

  <!-- Payment Message -->
  <?php if ($payment_done): ?>
    <div class="message">✅ Payment Successful! Thank you for your order.</div>
  <?php endif; ?>

</body>
</html>
