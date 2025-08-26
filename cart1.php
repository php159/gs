<?php
session_start();

// Add product to cart
if (isset($_GET['product'], $_GET['price'])) {
    $product = [
        'name'  => urldecode($_GET['product']),
        'price' => intval($_GET['price']),
    ];
    $_SESSION['cart'][] = $product;
    header("Location: cart1.php");
    exit;
}

// Clear cart
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    unset($_SESSION['cart']);
    header("Location: cart1.php");
    exit;
}

// Payment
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
  <title>Home Products Cart 🏠🛒</title>
  <style>
    /* Reset & base */
    * {
      box-sizing: border-box;
      transition: all 0.3s ease;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f4f8;
      margin: 0;
      padding: 30px 20px;
      color: #333;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    h1, h2, h3 {
      color: #222;
    }

    /* Container */
    .container {
      max-width: 1200px;
      width: 100%;
    }

    /* Products Grid */
    .products-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 24px;
      margin-bottom: 50px;
    }

    /* Product Card */
    .product {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.08);
      padding: 20px;
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }

    .product img {
      width: 180px;
      height: 180px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .discount-badge {
      position: absolute;
      top: 12px;
      left: 12px;
      background: #e63946;
      color: #fff;
      padding: 5px 10px;
      font-weight: 700;
      font-size: 0.85rem;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
      user-select: none;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .product h3 {
      margin: 0 0 10px;
      font-weight: 700;
      font-size: 1.1rem;
      color: #1d3557;
    }

    .price {
      font-size: 1.1rem;
      font-weight: 600;
      color: #2a9d8f;
      margin-bottom: 10px;
    }

    .original-price {
      text-decoration: line-through;
      color: #888;
      margin-right: 8px;
      font-weight: 500;
    }

    .order-btn {
      margin-top: auto;
      background: #2a9d8f;
      color: #fff;
      padding: 10px 20px;
      border-radius: 25px;
      font-weight: 700;
      text-decoration: none;
      display: inline-block;
      box-shadow: 0 5px 15px rgba(42,157,143,0.3);
      cursor: pointer;
    }

    .order-btn:hover {
      background: #21867a;
      box-shadow: 0 7px 20px rgba(33,134,122,0.45);
    }

    /* Cart Section */
    .cart-header {
      font-size: 1.6rem;
      font-weight: 700;
      margin-bottom: 20px;
      text-align: center;
      color: #264653;
    }

    .cart {
      max-width: 700px;
      width: 100%;
      background: #fff;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }

    .cart-item {
      display: flex;
      justify-content: space-between;
      padding: 12px 0;
      border-bottom: 1px solid #eee;
      font-weight: 600;
      color: #264653;
    }
    .cart-item:last-child {
      border-bottom: none;
    }

    .total-section {
      text-align: right;
      font-size: 1.3rem;
      font-weight: 700;
      margin-top: 15px;
      color: #1d3557;
    }

    .clear-btn {
      background: #e63946;
      border: none;
      color: white;
      padding: 12px 28px;
      border-radius: 30px;
      cursor: pointer;
      font-weight: 700;
      box-shadow: 0 5px 15px rgba(230,57,70,0.3);
      transition: background 0.3s ease;
      margin-top: 20px;
      display: block;
      margin-left: auto;
      font-size: 1rem;
    }
    .clear-btn:hover {
      background: #b22a36;
    }

    /* Payment Form */
    .payment-form {
      background: #fff;
      padding: 30px 25px;
      border-radius: 12px;
      max-width: 450px;
      margin: 0 auto 40px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    .payment-form h3 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: 700;
      color: #264653;
    }
    .payment-form input {
      width: 100%;
      padding: 12px 15px;
      margin-bottom: 20px;
      border-radius: 10px;
      border: 1.5px solid #ccc;
      font-size: 1rem;
      font-weight: 500;
      outline-offset: 2px;
      outline-color: #2a9d8f;
      transition: border-color 0.3s ease;
    }
    .payment-form input:focus {
      border-color: #2a9d8f;
      box-shadow: 0 0 8px #2a9d8f44;
    }
    .payment-form button {
      width: 100%;
      background: #2a9d8f;
      border: none;
      color: white;
      padding: 14px;
      font-size: 1.1rem;
      border-radius: 25px;
      cursor: pointer;
      font-weight: 700;
      box-shadow: 0 5px 15px rgba(42,157,143,0.4);
      transition: background 0.3s ease;
    }
    .payment-form button:hover {
      background: #21867a;
      box-shadow: 0 7px 20px rgba(33,134,122,0.6);
    }

    /* Success message */
    .message {
      text-align: center;
      background: #2a9d8f;
      color: white;
      font-weight: 700;
      padding: 15px 25px;
      border-radius: 10px;
      max-width: 400px;
      margin: 25px auto 0;
      box-shadow: 0 5px 15px rgba(42,157,143,0.5);
      user-select: none;
    }

    /* Responsive tweaks */
    @media (max-width: 600px) {
      body {
        padding: 20px 10px;
      }
      .products-container {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      }
      .cart {
        padding: 20px;
      }
      .payment-form {
        padding: 25px 20px;
      }
    }
  </style>
</head>
<body>

  <div class="container">

    <h1 style="text-align:center; margin-bottom: 40px; color:#1d3557;">🏠 Beautiful Home Products Store</h1>

    <!-- HOME PRODUCTS -->
    <div class="products-container">
      <?php
      $home_items = [
        ['name'=>'Wooden Study Table','price'=>5999,'orig'=>7999,'img'=>'images/home/Modern-Minimalist-Wooden-Study-Desk-with-Scandinavian-Inspired-Storage-Shelves-1.webp'],
        ['name'=>'King Size Bed','price'=>15000,'orig'=>18000,'img'=>'images/home/51u6Ws-jtzL.jpg'],
        ['name'=>'Wall Clock','price'=>799,'orig'=>1000,'img'=>'images/home/W0046PA01_1.webp'],
        ['name'=>'Decorative Vase','price'=>2000,'orig'=>2500,'img'=>'images/home/S80622-05P.webp'],
        ['name'=>'LED Ceiling Light','price'=>1800,'orig'=>2250,'img'=>'images/home/51n-1i+aMTL._UF1000,1000_QL80_.jpg'],
        ['name'=>'Cotton Bedsheet Set','price'=>2500,'orig'=>3125,'img'=>'images/home/images.jpg'],
        ['name'=>'Kitchen Organizer Rack','price'=>4500,'orig'=>5625,'img'=>'images/home/T1_3f068e49-c59a-4704-b351-37461bcedb70.webp'],
        ['name'=>'Curtains (Set of 2)','price'=>10000,'orig'=>12500,'img'=>'images/home/71Xoopo7MXL._UF894,1000_QL80_.jpg'],
        ['name'=>'Sofa Set','price'=>3000,'orig'=>3750,'img'=>'images/home/3_1_1_seater_green_sofa_online_1.webp'],
        ['name'=>'Wooden Shoe Rack','price'=>5500,'orig'=>6875,'img'=>'images/home/filaria-engineered-wood-shoe-rack-shoe-cabinet-slipper-stand-walnut-white-d-i-y-product-images-orvuz30vqmp-p602309336-0-202306101620.webp'],
      ];
      foreach ($home_items as $item):
        $encodedName = urlencode($item['name']);
      ?>
        <div class="product">
          <span class="discount-badge">20% OFF</span>
          <img src="<?= htmlspecialchars($item['img']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy" />
          <h3><?= htmlspecialchars($item['name']) ?></h3>
          <p class="price">
            <span class="original-price">₹<?= number_format($item['orig']) ?></span>₹<?= number_format($item['price']) ?>
          </p>
          <a class="order-btn" href="cart1.php?product=<?= $encodedName ?>&price=<?= $item['price'] ?>">Order Now</a>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- CART SECTION -->
    <div class="cart-header">🛒 Items in Cart</div>
    <div class="cart">
      <?php 
        $total = 0;
        if (!empty($_SESSION['cart'])):
          foreach ($_SESSION['cart'] as $item):
            $total += $item['price'];
      ?>
        <div class="cart-item">
          <div><?= htmlspecialchars($item['name']) ?></div>
          <div>₹<?= number_format($item['price']) ?></div>
        </div>
      <?php endforeach; else: ?>
        <p style="text-align:center; width:100%; padding: 20px 0; color: #666;">Your cart is empty.</p>
      <?php endif; ?>
      <?php if (!empty($_SESSION['cart'])): ?>
        <div class="total-section">Total: ₹<?= number_format($total) ?></div>
        <button class="clear-btn" onclick="if(confirm('Are you sure you want to clear your cart?')) { window.location='cart1.php?action=clear'; }">Clear Cart</button>
      <?php endif; ?>
    </div>

    <!-- PAYMENT -->
    <?php if (!empty($_SESSION['cart'])): ?>
      <div class="payment-form">
        <h3>💳 Enter Payment Details</h3>
        <form method="post" action="">
          <input type="text" name="fullname" placeholder="Full Name" required autocomplete="name" />
          <input type="text" name="cardnumber" placeholder="Card Number (Dummy)" required maxlength="19" autocomplete="cc-number" pattern="\d{13,19}" title="Please enter a valid card number" />
          <input type="text" name="expiry" placeholder="Expiry Date (MM/YY)" required maxlength="5" pattern="(0[1-9]|1[0-2])\/?([0-9]{2})" title="Format MM/YY" autocomplete="cc-exp" />
          <input type="text" name="cvv" placeholder="CVV" required maxlength="4" pattern="\d{3,4}" title="3 or 4 digit CVV" autocomplete="cc-csc" />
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
