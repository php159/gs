<?php
session_start();

// Add product to cart
if (isset($_GET['product'], $_GET['price'])) {
    $product = [
        'name'  => urldecode($_GET['product']),
        'price' => intval($_GET['price']),
    ];
    $_SESSION['cart'][] = $product;
    header("Location: cart3.php");
    exit;
}

// Clear cart
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    unset($_SESSION['cart']);
    header("Location: cart3.php");
    exit;
}

// Payment
$payment_done = false;
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['pay_now'])) {
    // Here, normally you’d validate and process payment securely
    $payment_done = true;
    unset($_SESSION['cart']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>🛒 Modern Cart with Payment</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
  
  body {
    font-family: 'Poppins', sans-serif;
    background: #f4f7f9;
    margin: 0; padding: 30px;
    color: #333;
  }
  
  .container {
    max-width: 1200px;
    margin: auto;
  }

  h2 {
    text-align: center;
    font-weight: 600;
    margin-bottom: 30px;
    color: #2c3e50;
  }

  .products-container, .cart {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
    justify-content: center;
  }

  .product, .cart-item {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
    padding: 20px;
    width: 230px;
    position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .product:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 30px rgba(0,0,0,0.15);
  }

  .product img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 12px;
  }

  h3 {
    font-size: 1.1rem;
    margin-bottom: 8px;
    color: #34495e;
  }

  p {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 12px;
    color: #27ae60;
  }

  .original-price {
    text-decoration: line-through;
    color: #a0a0a0;
    font-weight: 400;
    margin-right: 8px;
  }

  .discount-badge {
    background-color: #e74c3c;
    color: white;
    padding: 5px 9px;
    font-size: 0.85rem;
    font-weight: 600;
    position: absolute;
    top: 12px;
    left: 12px;
    border-radius: 6px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    user-select: none;
  }

  .order-btn {
    background-color: #27ae60;
    color: white;
    padding: 12px 18px;
    border-radius: 8px;
    text-align: center;
    display: inline-block;
    width: 100%;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 0.3s ease;
  }

  .order-btn:hover {
    background-color: #219150;
  }

  /* Cart section */
  .cart-header {
    text-align: center;
    font-size: 1.6rem;
    font-weight: 700;
    margin: 60px 0 24px;
    color: #34495e;
  }

  .cart-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 1rem;
    color: #34495e;
  }

  .cart-item h4 {
    margin: 0;
  }

  .cart-item p {
    margin: 0;
    font-weight: 700;
    color: #27ae60;
  }

  .empty-cart-msg {
    font-style: italic;
    color: #888;
    width: 100%;
    text-align: center;
    padding: 30px 0;
  }

  /* Total and Clear Cart button */
  .cart-footer {
    margin-top: 24px;
    text-align: center;
  }

  .total-amount {
    font-size: 1.4rem;
    font-weight: 700;
    color: #2c3e50;
  }

  .clear-btn {
    background-color: #e74c3c;
    border: none;
    padding: 12px 28px;
    margin-top: 20px;
    border-radius: 8px;
    font-weight: 600;
    color: white;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .clear-btn:hover {
    background-color: #c0392b;
  }

  /* Payment Form */
  .payment-form {
    background: #fff;
    max-width: 400px;
    margin: 40px auto 60px;
    padding: 30px 28px;
    border-radius: 12px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
  }

  .payment-form h3 {
    text-align: center;
    margin-bottom: 30px;
    font-weight: 700;
    color: #2c3e50;
  }

  .payment-form input {
    width: 100%;
    padding: 14px 12px;
    border-radius: 8px;
    border: 1.5px solid #ccc;
    margin-bottom: 20px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
  }

  .payment-form input:focus {
    border-color: #27ae60;
    outline: none;
  }

  .payment-form button {
    width: 100%;
    padding: 14px;
    background-color: #27ae60;
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: 700;
    font-size: 1.1rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .payment-form button:hover {
    background-color: #219150;
  }

  /* Payment success message */
  .message {
    text-align: center;
    color: #27ae60;
    font-weight: 700;
    font-size: 1.3rem;
    margin-top: 40px;
  }

  /* Responsive */
  @media (max-width: 600px) {
    .products-container, .cart {
      flex-direction: column;
      align-items: center;
    }

    .product, .cart-item {
      width: 90%;
    }

    .payment-form {
      width: 90%;
      padding: 24px;
    }
  }
</style>
</head>
<body>
<div class="container">

  <h2>🏠 Home Appliances</h2>
  <div class="products-container">
    <?php
    $home_items = [
      ['name'=>'LG 260L Refrigerator','price'=>22499,'img'=>'images/Appliances/GL-I292RPZX-Refrigerators-Front-View-D-01.avif'],
      ['name'=>'Samsung 7kg Washing Machine','price'=>18999,'img'=>'images/Appliances/71a8akl5+LL.jpg'],
      ['name'=>'IFB Microwave Oven','price'=>7499,'img'=>'images/Appliances/6_bc36e610-ce3f-4d5a-b669-243626f4921a_1024x1024.webp'],
      ['name'=>'Voltas 1.5 Ton AC','price'=>32499,'img'=>'images/Appliances/41jNjA3yygL.jpg'],
      ['name'=>'Philips Mixer Grinder','price'=>2299,'img'=>'images/Appliances/hl7704-00-black-philips-original-imahcnf2uzrg439m.webp'],
      ['name'=>'Prestige Induction Cooktop','price'=>1899,'img'=>'images/Appliances/6736-41999-IMG1.webp'],
      ['name'=>'Eureka Forbes Vacuum Cleaner','price'=>4499,'img'=>'images/Appliances/1_49.webp'],
      ['name'=>'Bajaj Electric Kettle','price'=>999,'img'=>'images/Appliances/images.jpg'],
      ['name'=>'Crompton Water Heater','price'=>3499,'img'=>'images/Appliances/Arno-Neo-Slider_1_4_1.webp'],
      ['name'=>'Dyson Air Purifier','price'=>27999,'img'=>'images/Appliances/07_pop_cools_you_panel_HP07_800x450.jpg']
    ];
    foreach ($home_items as $item):
      $encodedName = urlencode($item['name']);
    ?>
      <div class="product">
        <span class="discount-badge">20% OFF</span>
        <img src="<?= htmlspecialchars($item['img']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy" />
        <h3><?= htmlspecialchars($item['name']) ?></h3>
        <p>
          <span class="original-price">₹<?= number_format($item['price']) ?></span>
          ₹<?= number_format(round($item['price'] * 0.8)) ?>
        </p>
        <a class="order-btn" href="cart3.php?product=<?= $encodedName ?>&price=<?= round($item['price'] * 0.8) ?>">Order Now</a>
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
      <p class="empty-cart-msg">Your cart is empty.</p>
    <?php endif; ?>
  </div>

  <?php if (!empty($_SESSION['cart'])): ?>
    <div class="cart-footer">
      <div class="total-amount">Total: ₹<?= number_format($total) ?></div>
      <form method="get" action="cart3.php" style="margin-top: 12px;">
        <button type="submit" name="action" value="clear" class="clear-btn">Clear Cart</button>
      </form>
    </div>

    <div class="payment-form">
      <h3>💳 Enter Payment Details</h3>
      <form method="post" action="">
        <input type="text" name="fullname" placeholder="Full Name" required autocomplete="name" />
        <input type="text" name="cardnumber" placeholder="Card Number (Dummy)" required autocomplete="cc-number" maxlength="16" />
        <input type="text" name="expiry" placeholder="Expiry Date (MM/YY)" required autocomplete="cc-exp" maxlength="5" pattern="\d{2}/\d{2}" title="MM/YY format" />
        <input type="text" name="cvv" placeholder="CVV" required autocomplete="cc-csc" maxlength="4" pattern="\d{3,4}" title="3 or 4 digit CVV" />
        <button type="submit" name="pay_now">Pay ₹<?= number_format($total) ?></button>
      </form>
    </div>
  <?php endif; ?>

  <?php if ($payment_done): ?>
    <div class="message">✅ Payment Successful! Thank you for shopping with us.</div>
  <?php endif; ?>

</div>
</body>
</html>
