<?php
// Get product data from URL parameters if available
$product = isset($_GET['product']) ? htmlspecialchars($_GET['product']) : '';
$price = isset($_GET['price']) ? htmlspecialchars($_GET['price']) : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Top 10 Mobiles & Orders</title>
  <style>
    /* Reset & base */
    * {
      box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f9fbfd;
      margin: 0;
      padding: 20px;
      color: #222;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }
    h1, h2, h3 {
      color: #2874f0;
      margin-top: 0;
    }

    /* Product grid */
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 24px;
      max-width: 1200px;
      margin: 0 auto;
    }
    
    /* Product card */
    .product-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.07);
      padding: 20px;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
    }
    .product-card:hover,
    .product-card:focus-within {
      transform: translateY(-6px);
      box-shadow: 0 12px 24px rgba(0,0,0,0.15);
      outline: none;
    }
    .product-card img {
      width: 180px;
      height: 180px;
      object-fit: contain;
      border-radius: 10px;
      margin-bottom: 16px;
    }
    .product-card h3 {
      font-size: 1.2rem;
      margin-bottom: 8px;
      color: #222;
    }
    .price {
      font-size: 1rem;
      color: #555;
      margin-bottom: 14px;
      font-weight: 600;
    }
    .order-btn {
      display: inline-block;
      padding: 12px 28px;
      background-color: #2874f0;
      color: #fff;
      border-radius: 28px;
      font-weight: 600;
      text-decoration: none;
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
      box-shadow: 0 4px 12px rgba(40, 116, 240, 0.3);
    }
    .order-btn:hover,
    .order-btn:focus {
      background-color: #1c5dbd;
      box-shadow: 0 6px 18px rgba(28, 93, 189, 0.6);
      outline: none;
    }

    /* Cart / order container */
    .cart-container {
      max-width: 450px;
      margin: 40px auto;
      background: #fff;
      padding: 30px 35px;
      border-radius: 14px;
      box-shadow: 0 6px 22px rgba(0,0,0,0.1);
      text-align: center;
      font-size: 1.1rem;
    }
    .cart-container img {
      width: 280px;
      height: 280px;
      object-fit: contain;
      border-radius: 14px;
      margin-bottom: 24px;
      box-shadow: 0 6px 20px rgba(40, 116, 240, 0.25);
    }
    .cart-container h1 {
      font-size: 2rem;
      margin-bottom: 14px;
      color: #2874f0;
      letter-spacing: 1px;
    }
    .cart-container h2 {
      margin-bottom: 10px;
      color: #222;
      font-weight: 700;
    }
    .cart-container p {
      color: #444;
      margin-bottom: 30px;
      font-weight: 600;
    }
    .back-btn {
      display: inline-block;
      padding: 12px 32px;
      background: #555;
      color: white;
      border-radius: 28px;
      font-weight: 600;
      text-decoration: none;
      transition: background-color 0.3s ease;
      box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }
    .back-btn:hover,
    .back-btn:focus {
      background: #222;
      outline: none;
    }

    /* Accessibility */
    .product-card:focus-within {
      outline: 3px solid #2874f0;
      outline-offset: 4px;
    }
  </style>
</head>
<body>

<?php if ($product && $price): ?>

  <?php
  // Map products to images for display in cart
  $images = [
    "iPhone 14" => "images/mobiles/iphone.jpg",
    "Samsung Galaxy S22" => "images/mobiles/samsung s22.jpg",
    "OnePlus 11R" => "images/mobiles/10r-black.png",
    "Realme Narzo 60" => "images/mobiles/realme-narzo-60.jpg",
    "Xiaomi Redmi Note 12" => "images/mobiles/redmi12.webp",
    "Motorola Edge 40" => "images/mobiles/images.jpg",
    "Vivo V27" => "images/mobiles/Vivo-v27-blue.jpg",
    "iQOO Neo 7" => "images/mobiles/iqoo 12.jpg",
    "POCO X5 Pro" => "images/mobiles/poco x5.avif",
    "Infinix Zero 5G" => "images/mobiles/zero-40-5g.webp"
  ];
  $imagePath = isset($images[$product]) ? $images[$product] : '';
  ?>

  <section class="cart-container" role="region" aria-label="Order Summary">
    <h1>Order Summary</h1>
    <?php if ($imagePath): ?>
      <img src="<?php echo $imagePath; ?>" alt="Image of <?php echo $product; ?>" />
    <?php endif; ?>
    <h2><?php echo $product; ?></h2>
    <p>Price: ₹<?php echo number_format((int)$price); ?></p>
    <a class="order-btn" href="cart.php">Place Order</a>
    <br><br>
    <a class="back-btn" href="cart.php" aria-label="Back to product list">← Back to Products</a>
  </section>

<?php else: ?>

  <h2>Top 10 Mobiles</h2>

  <section class="product-grid" role="list">

    <?php
    // Data array for easy management
    $products = [
      ["name" => "iPhone 14", "price" => 74999, "image" => "images/mobiles/iphone.jpg"],
      ["name" => "Samsung Galaxy S22", "price" => 62999, "image" => "images/mobiles/samsung s22.jpg"],
      ["name" => "OnePlus 11R", "price" => 39999, "image" => "images/mobiles/10r-black.png"],
      ["name" => "Realme Narzo 60", "price" => 14499, "image" => "images/mobiles/realme-narzo-60.jpg"],
      ["name" => "Xiaomi Redmi Note 12", "price" => 13499, "image" => "images/mobiles/redmi12.webp"],
      ["name" => "Motorola Edge 40", "price" => 26999, "image" => "images/mobiles/images.jpg"],
      ["name" => "Vivo V27", "price" => 32999, "image" => "images/mobiles/Vivo-v27-blue.jpg"],
      ["name" => "iQOO Neo 7", "price" => 27999, "image" => "images/mobiles/iqoo 12.jpg"],
      ["name" => "POCO X5 Pro", "price" => 20999, "image" => "images/mobiles/poco x5.avif"],
      ["name" => "Infinix Zero 5G", "price" => 12999, "image" => "images/mobiles/zero-40-5g.webp"],
    ];

    foreach ($products as $item):
      $urlProduct = urlencode($item['name']);
      $urlPrice = $item['price'];
    ?>
      <article class="product-card" role="listitem" tabindex="0">
        <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" />
        <h3><?php echo $item['name']; ?></h3>
        <p class="price">₹<?php echo number_format($item['price']); ?></p>
        <a href="?product=<?php echo $urlProduct; ?>&price=<?php echo $urlPrice; ?>" class="order-btn" aria-label="Order <?php echo $item['name']; ?>">Order Now</a>
      </article>
    <?php endforeach; ?>

  </section>

<?php endif; ?>

</body>
</html>
