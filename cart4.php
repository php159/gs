<?php
session_start();

// 1. Add to cart via GET (Order Now buttons)
if (isset($_GET['product'], $_GET['price'])) {
    $product = [
        'name'  => urldecode($_GET['product']),
        'price' => intval($_GET['price']),
    ];
    $_SESSION['cart'][] = $product;
    header("Location: cart4.php"); // Prevent duplicate additions on refresh
    exit;
}

// 2. Clear cart
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    unset($_SESSION['cart']);
    header("Location: cart4.php");
    exit;
}

// 3. Fake payment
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
<title>Modern Cart with Payment</title>
<style>
  /* Reset & Base */
  *, *::before, *::after {
    box-sizing: border-box;
  }
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f5f7fa;
    color: #333;
    margin: 0; padding: 40px 20px;
  }

  h1, h2, h3, h4 {
    margin: 0 0 12px;
  }

  a {
    text-decoration: none;
    color: inherit;
  }

  /* Container */
  .products-container {
    display: grid;
    grid-template-columns: repeat(auto-fill,minmax(240px,1fr));
    gap: 24px;
    max-width: 1200px;
    margin: 0 auto 40px;
  }

  .product {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    padding: 20px;
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform 0.2s ease;
  }
  .product:hover {
    transform: translateY(-6px);
  }

  .product img {
    width: 180px;
    height: 180px;
    object-fit: contain;
    border-radius: 10px;
    margin-bottom: 15px;
  }

  .discount-badge {
    position: absolute;
    top: 16px;
    left: 16px;
    background-color: #e55353;
    color: white;
    font-weight: 700;
    font-size: 0.85rem;
    padding: 4px 10px;
    border-radius: 6px;
    letter-spacing: 0.03em;
    user-select: none;
  }

  .product h3 {
    font-size: 1.1rem;
    text-align: center;
    flex-grow: 1;
    color: #222;
  }

  .product p {
    font-size: 1.1rem;
    font-weight: 600;
    margin-top: 8px;
    color: #2a9d8f;
  }

  .order-btn {
    background-color: #2a9d8f;
    color: #fff;
    font-weight: 600;
    padding: 12px 18px;
    border-radius: 8px;
    margin-top: 14px;
    transition: background-color 0.3s ease;
    box-shadow: 0 4px 10px rgba(42, 157, 143, 0.4);
  }
  .order-btn:hover, .order-btn:focus {
    background-color: #24796b;
    box-shadow: 0 6px 12px rgba(36, 121, 107, 0.7);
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

  .cart-item:last-child {
    border-bottom: none;
  }
  .cart-item h4 {
    color: #264653;
  }
  .cart-item p {
    color: #2a9d8f;
  }

  /* Total & Clear */
  .total-price {
    max-width: 700px;
    margin: 0 auto 24px;
    font-size: 1.4rem;
    font-weight: 700;
    color: #e76f51;
    text-align: right;
  }
  .clear-btn {
    display: block;
    max-width: 700px;
    margin: 0 auto 60px;
    background-color: #e76f51;
    border: none;
    color: white;
    padding: 14px 24px;
    font-weight: 700;
    border-radius: 10px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    box-shadow: 0 4px 12px rgba(231, 111, 81, 0.5);
  }
  .clear-btn:hover, .clear-btn:focus {
    background-color: #c94c3c;
    box-shadow: 0 6px 14px rgba(201, 76, 60, 0.7);
  }

  /* Payment Form */
  .payment-form {
    max-width: 400px;
    margin: 0 auto 80px;
    background: white;
    padding: 30px 25px;
    border-radius: 14px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  }
  .payment-form h3 {
    text-align: center;
    margin-bottom: 28px;
    color: #264653;
  }
  .payment-form input {
    width: 100%;
    padding: 14px 15px;
    margin-bottom: 18px;
    border-radius: 8px;
    border: 1.5px solid #ccc;
    font-size: 1rem;
    transition: border-color 0.3s ease;
  }
  .payment-form input:focus {
    outline: none;
    border-color: #2a9d8f;
    box-shadow: 0 0 6px rgba(42, 157, 143, 0.5);
  }
  .payment-form button {
    width: 100%;
    background-color: #2a9d8f;
    color: white;
    border: none;
    padding: 16px 0;
    font-size: 1.1rem;
    font-weight: 700;
    border-radius: 12px;
    cursor: pointer;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 6px 15px rgba(42, 157, 143, 0.6);
  }
  .payment-form button:hover, .payment-form button:focus {
    background-color: #1e6d6a;
    box-shadow: 0 8px 20px rgba(30, 109, 106, 0.8);
  }

  /* Payment Success Message */
  .message {
    max-width: 400px;
    margin: 40px auto;
    background: #d4edda;
    border: 1.5px solid #28a745;
    color: #155724;
    font-weight: 700;
    font-size: 1.2rem;
    text-align: center;
    border-radius: 12px;
    padding: 20px;
  }

  /* Responsive tweaks */
  @media (max-width: 480px) {
    .products-container {
      grid-template-columns: 1fr;
    }
    .cart {
      max-width: 100%;
      padding: 20px;
    }
    .total-price, .clear-btn {
      max-width: 100%;
    }
  }
</style>
</head>
<body>

  <h1 style="text-align:center; color:#264653; margin-bottom: 50px;">🛒 Electronics Store</h1>

  <!-- 1. Products Section -->
  <div class="products-container">
    <?php
    $Electronics = [
        ['name'=>'Sony WH‑1000XM5 Headphones','price'=>29999,'img'=>'sony wh.avif'],
        ['name'=>'Samsung 55" 4K Smart TV','price'=>54999,'img'=>'images/headphone/tv.avif'],
        ['name'=>'Apple iPad Air 5th Gen','price'=>59999,'img'=>'images/headphone/61XZQXFQeVL._UF1000,1000_QL80_.jpg'],
        ['name'=>'Canon EOS 1500D DSLR','price'=>35499,'img'=>'images/headphone/download.jpg'],
        ['name'=>'LG 260L Refrigerator','price'=>21000,'img'=>'images/headphone/61+pdg8CfmL._AC_UL210_SR210,210_.jpg'],
        ['name'=>'HP Pavilion Laptop 15"','price'=>52999,'img'=>'images/headphone/images.jpg'],
        ['name'=>'boAt Airdopes 141','price'=>1199,'img'=>'images/headphone/61dGwBIwaDL.jpg'],
        ['name'=>'Amazon Echo Dot (5th Gen)','price'=>4999,'img'=>'images/headphone/71jNr0MoZEL._UF894,1000_QL80_.jpg'],
        ['name'=>'Sony PlayStation 5','price'=>49999,'img'=>'images/headphone/ps5-pro-1.webp'],
        ['name'=>'Dell 27" Monitor','price'=>18999,'img'=>'images/headphone/633b691b07fee90b9239104e-dell-27-led-backlit-lcd-monitor-se2719h.jpg']
    ];
    foreach ($Electronics as $m):
      $encodedName = urlencode($m['name']);
    ?>
      <div class="product">
        <span class="discount-badge">20% OFF</span>
        <img src="<?= htmlspecialchars($m['img']) ?>" alt="<?= htmlspecialchars($m['name']) ?>" loading="lazy" />
        <h3><?= htmlspecialchars($m['name']) ?></h3>
        <p>₹<?= number_format($m['price']) ?></p>
        <a class="order-btn" href="cart4.php?product=<?= $encodedName ?>&price=<?= $m['price'] ?>">Order Now</a>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- 2. Cart Section -->
  <div class="cart-header">🛍️ Items in Your Cart</div>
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
      <p style="text-align:center; width:100%; color:#777; font-style: italic;">Your cart is empty.</p>
    <?php endif; ?>
  </div>

  <!-- 3. Total & Clear Cart -->
  <?php if (!empty($_SESSION['cart'])): ?>
    <div class="total-price">Total: ₹<?= number_format($total) ?></div>
    <button class="clear-btn" onclick="if(confirm('Are you sure you want to clear your cart?')) { window.location.href='cart4.php?action=clear'; }">Clear Cart</button>
  <?php endif; ?>

  <!-- 4. Payment Form -->
  <?php if (!empty($_SESSION['cart'])): ?>
    <div class="payment-form" aria-label="Payment form">
      <h3>💳 Payment Details</h3>
      <form method="post" action="">
        <input type="text" name="fullname" placeholder="Full Name" required autocomplete="name" />
        <input type="text" name="cardnumber" placeholder="Card Number (Dummy)" required autocomplete="cc-number" pattern="\d{13,19}" title="Enter your card number"/>
        <input type="text" name="expiry" placeholder="Expiry Date (MM/YY)" required pattern="(0[1-9]|1[0-2])\/\d{2}" title="Format MM/YY" autocomplete="cc-exp" />
        <input type="text" name="cvv" placeholder="CVV" required pattern="\d{3,4}" title="3 or 4 digit CVV" autocomplete="cc-csc" />
        <button type="submit" name="pay_now" aria-label="Pay Now">Pay ₹<?= number_format($total) ?></button>
      </form>
    </div>
  <?php endif; ?>

  <!-- 5. Payment Message -->
  <?php if ($payment_done): ?>
    <div class="message" role="alert" aria-live="assertive">✅ Payment Successful! Thank you for your order.</div>
  <?php endif; ?>

</body>
</html>
