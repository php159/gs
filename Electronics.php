<?php
// Sanitize and get product details from URL if set
$productName  = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : '';
$productPrice = isset($_GET['price']) ? htmlspecialchars($_GET['price']) : '';
$productImage = isset($_GET['image']) ? htmlspecialchars($_GET['image']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Flipkart Clone - Electronics</title>
<style>
  /* Reset and basics */
  * {
    margin: 0; padding: 0; box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  body {
    background-color: #f7f9fc;
    color: #333;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }
  header {
    background: #2874f0;
    color: white;
    padding: 18px 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
  }
  .logo {
    font-size: 28px;
    font-weight: 700;
    letter-spacing: 1.2px;
  }
  header input[type="search"] {
    flex-grow: 1;
    max-width: 500px;
    margin: 0 25px;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    font-size: 16px;
  }
  nav a {
    color: white;
    margin-left: 22px;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s ease;
  }
  nav a:hover {
    color: #c7dafc;
  }
  .banner {
    background: #f0c14b;
    color: #2874f0;
    text-align: center;
    padding: 50px 20px;
    font-size: 2.4rem;
    font-weight: 700;
    letter-spacing: 1px;
    box-shadow: inset 0 -4px 15px rgba(0,0,0,0.1);
    user-select: none;
  }
  main {
    flex-grow: 1;
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px 40px;
  }
  h2 {
    font-weight: 700;
    font-size: 2rem;
    margin-bottom: 30px;
    text-align: center;
    color: #1a3e7e;
  }
      .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 24px;
      max-width: 1200px;
      margin: 0 auto;
    }
  .product, .cart-product {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    text-align: center;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }
  .product:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 40px rgba(0,0,0,0.12);
  }
  .product img, .cart-product img {
    max-width: 100%;
    height: 160px;
    object-fit: contain;
    margin-bottom: 15px;
    border-radius: 6px;
  }
  .product h3, .cart-product h3 {
    font-size: 1.1rem;
    color: #444;
    margin-bottom: 8px;
    min-height: 48px;
  }
  .product p, .cart-product p {
    font-size: 1rem;
    font-weight: 600;
    color: #2e7d32; /* greenish */
    margin-bottom: 16px;
  }
  .order-btn {
    display: inline-block;
    padding: 12px 28px;
    background-color: #2874f0;
    color: white;
    border-radius: 30px;
    font-weight: 700;
    font-size: 1rem;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(40,116,240,0.4);
    transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.2s ease;
    user-select: none;
  }
  .order-btn:hover {
    background-color: #1b4ec8;
    box-shadow: 0 6px 20px rgba(27,78,200,0.6);
    transform: translateY(-3px);
  }
  /* Cart container styling */
  .cart-container {
    max-width: 480px;
    margin: 0 auto;
    background: white;
    padding: 30px 25px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    text-align: center;
  }
  .cart-container h1 {
    margin-bottom: 30px;
    font-size: 2rem;
    color: #2874f0;
  }
  .cart-product img {
    height: 180px;
  }
  .back-btn {
    margin-top: 30px;
    background-color: #2a73e8;
    color: white;
    padding: 14px 36px;
    font-weight: 700;
    border-radius: 40px;
    text-decoration: none;
    box-shadow: 0 6px 15px rgba(42,115,232,0.5);
    transition: background-color 0.3s ease, transform 0.2s ease;
  }
  .back-btn:hover {
    background-color: #1d4fbb;
    transform: translateY(-4px);
  }
  footer {
    background: #2874f0;
    color: white;
    padding: 18px 20px;
    font-size: 0.9rem;
    font-weight: 600;
    text-align: center;
    user-select: none;
    margin-top: auto;
  }
  /* Responsive tweaks */
  @media (max-width: 600px) {
    header {
      justify-content: center;
      gap: 15px;
    }
    header input[type="search"] {
      margin: 0;
      max-width: 100%;
    }
    nav a {
      margin-left: 12px;
      font-size: 14px;
    }
  }
</style>
</head>
<body>

<header>
  <div class="logo">Flipkart</div>
  <input type="search" placeholder="Search for products, brands and more" aria-label="Search" />
  <nav>
    <a href="#">Login</a>
    <a href="#">Cart</a>
    <a href="#">More</a>
  </nav>
</header>

<div class="banner">
  Best Electronics at Amazing Prices!
</div>

<main>
<?php if ($productName && $productPrice && $productImage): ?>
  <section class="cart-container" aria-label="Selected Product in Cart">
    <h1>Your Cart</h1>
    <div class="cart-product" role="article">
      <img src="<?php echo $productImage; ?>" alt="<?php echo $productName; ?>" />
      <h3><?php echo $productName; ?></h3>
      <p>Price: ₹<?php echo number_format($productPrice); ?></p>
      <a href="cart4.php" class="back-btn" role="button" tabindex="0">Order Now</a>
    </div>
  </section>
<?php else: ?>
  <h2>Top 10 Electronics</h2>
  <section class="product-grid" aria-label="Product List">
    <?php
    $products = [
      ['name' => 'Sony WH-1000XM5 Headphones', 'price' => 29999, 'image' => 'sony wh.avif'],
      ['name' => 'Samsung 55" 4K Smart TV', 'price' => 54999, 'image' => 'images/headphone/tv.avif'],
      ['name' => 'Apple iPad Air 5th Gen', 'price' => 59999, 'image' => 'images/headphone/61XZQXFQeVL._UF1000,1000_QL80_.jpg'],
      ['name' => 'Canon EOS 1500D DSLR', 'price' => 35499, 'image' => 'images/headphone/download.jpg'],
      ['name' => 'LG 260L Refrigerator', 'price' => 21000, 'image' => 'images/headphone/61+pdg8CfmL._AC_UL210_SR210,210_.jpg'],
      ['name' => 'HP Pavilion Laptop 15"', 'price' => 52999, 'image' => 'images/headphone/images.jpg'],
      ['name' => 'boAt Airdopes 141', 'price' => 1199, 'image' => 'images/headphone/61dGwBIwaDL.jpg'],
      ['name' => 'Amazon Echo Dot (5th Gen)', 'price' => 4999, 'image' => 'images/headphone/71jNr0MoZEL._UF894,1000_QL80_.jpg'],
      ['name' => 'Sony PlayStation 5', 'price' => 49999, 'image' => 'images/headphone/ps5-pro-1.webp'],
      ['name' => 'Dell 27" Monitor', 'price' => 18999, 'image' => 'images/headphone/633b691b07fee90b9239104e-dell-27-led-backlit-lcd-monitor-se2719h.jpg'],
    ];
    foreach ($products as $prod):
      $urlName  = urlencode($prod['name']);
      $urlPrice = urlencode($prod['price']);
      $urlImage = urlencode($prod['image']);
    ?>
      <article class="product" role="listitem">
        <img src="<?php echo $prod['image']; ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" loading="lazy" />
        <h3><?php echo htmlspecialchars($prod['name']); ?></h3>
        <p>₹<?php echo number_format($prod['price']); ?></p>
        <a href="?name=<?php echo $urlName; ?>&price=<?php echo $urlPrice; ?>&image=<?php echo $urlImage; ?>" class="order-btn" role="button" tabindex="0">Order Now</a>
      </article>
    <?php endforeach; ?>
  </section>
<?php endif; ?>
</main>

<footer>
  © 2025 Flipkart Clone | Designed by You
</footer>

</body>
</html>
