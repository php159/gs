<?php
// Sanitize inputs from URL parameters
$product = isset($_GET['product']) ? htmlspecialchars($_GET['product']) : null;
$price = isset($_GET['price']) ? htmlspecialchars($_GET['price']) : null;
$img = isset($_GET['img']) ? htmlspecialchars($_GET['img']) : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Home Essentials - Flipkart Clone</title>

  <style>
    /* Reset & Base */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background: #f9fafc;
      color: #444;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      font-size: 16px;
    }

    /* Header */
    header {
      background-color: #2874f0;
      color: white;
      padding: 15px 30px;
      display: flex;
      align-items: center;
      gap: 25px;
      box-shadow: 0 3px 8px rgb(40 116 240 / 0.3);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .logo {
      font-weight: 700;
      font-size: 26px;
      letter-spacing: 1.5px;
      cursor: pointer;
      user-select: none;
    }

    header input[type="search"] {
      flex-grow: 1;
      padding: 10px 15px;
      border-radius: 4px;
      border: none;
      font-size: 16px;
      transition: box-shadow 0.3s ease;
    }
    header input[type="search"]:focus {
      outline: none;
      box-shadow: 0 0 8px #1a4ecb;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      margin-left: 20px;
      padding: 8px 12px;
      border-radius: 4px;
      transition: background-color 0.3s ease;
    }
    nav a:hover {
      background-color: #1c5dbd;
    }

    /* Banner */
    .banner {
      background: url('https://source.unsplash.com/1200x400/?home,interior') no-repeat center/cover;
      color: white;
      text-align: center;
      padding: 70px 20px;
      font-size: 32px;
      font-weight: 600;
      text-shadow: 0 3px 8px rgba(0, 0, 0, 0.7);
      margin-bottom: 40px;
      user-select: none;
      letter-spacing: 1.1px;
    }

    /* Main */
    main {
      max-width: 1200px;
      margin: 0 auto 60px;
      padding: 0 20px;
      flex-grow: 1;
    }

    h2 {
      font-weight: 700;
      font-size: 28px;
      margin-bottom: 25px;
      color: #222;
      border-bottom: 2px solid #2874f0;
      padding-bottom: 8px;
      user-select: none;
    }

    /* Product Grid */
        .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 24px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .product {
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 6px 15px rgb(0 0 0 / 0.08);
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
      user-select: none;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      min-height: 340px;
    }

    .product:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 25px rgb(40 116 240 / 0.25);
    }

    .product img {
      max-width: 100%;
      height: 180px;
      object-fit: contain;
      margin-bottom: 18px;
      border-radius: 8px;
      background-color: #f7f7f7;
      box-shadow: inset 0 0 6px rgb(0 0 0 / 0.05);
    }

    .product h3 {
      font-size: 18px;
      color: #111;
      margin-bottom: 12px;
      flex-grow: 1;
      user-select: text;
    }

    .product p {
      font-size: 17px;
      font-weight: 700;
      color: #388e3c;
      margin-bottom: 15px;
      letter-spacing: 0.7px;
    }

    .order-btn {
      background-color: #2874f0;
      color: white;
      padding: 12px 22px;
      font-weight: 600;
      border-radius: 25px;
      text-decoration: none;
      transition: background-color 0.3s ease;
      display: inline-block;
      user-select: none;
      box-shadow: 0 4px 8px rgb(40 116 240 / 0.4);
    }

    .order-btn:hover {
      background-color: #1c5dbd;
    }

    /* Cart Container */
    .cart-container {
      background: white;
      max-width: 450px;
      margin: 60px auto 80px;
      padding: 40px 35px;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgb(0 0 0 / 0.12);
      text-align: center;
      user-select: none;
    }

    .cart-container h1 {
      font-size: 32px;
      margin-bottom: 30px;
      color: #2874f0;
      font-weight: 700;
    }

    .cart-container img {
      max-width: 100%;
      height: auto;
      border-radius: 12px;
      margin-bottom: 25px;
      box-shadow: 0 4px 14px rgb(40 116 240 / 0.3);
    }

    .cart-container p {
      font-size: 20px;
      margin: 12px 0;
      color: #333;
      font-weight: 600;
    }

    .price {
      color: #388e3c;
      font-size: 26px;
      font-weight: 800;
      margin-top: 15px;
      letter-spacing: 0.9px;
    }

    .btn-checkout {
      margin-top: 40px;
      padding: 14px 32px;
      font-size: 18px;
      font-weight: 700;
      background-color: #2874f0;
      color: white;
      border: none;
      border-radius: 30px;
      cursor: pointer;
      box-shadow: 0 6px 16px rgb(40 116 240 / 0.45);
      transition: background-color 0.3s ease;
      text-decoration: none;
      display: inline-block;
      user-select: none;
    }

    .btn-checkout:hover {
      background-color: #1c5dbd;
    }

    /* Footer */
    footer {
      background: white;
      text-align: center;
      padding: 25px 15px;
      color: #2874f0;
      font-weight: 600;
      letter-spacing: 0.8px;
      box-shadow: inset 0 1px 0 rgba(40, 116, 240, 0.1);
      user-select: none;
    }

    /* Responsive Adjustments */
    @media (max-width: 600px) {
      header {
        flex-wrap: wrap;
        gap: 15px;
      }

      nav a {
        margin-left: 10px;
        font-size: 14px;
      }

      .product-grid {
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 18px;
      }

      .product img {
        height: 130px;
      }

      .cart-container {
        max-width: 90vw;
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>

<header>
  <div class="logo">Flipkart</div>
  <input type="search" placeholder="Search for products, brands and more" aria-label="Search products" />
  <nav>
    <a href="home.php" aria-label="Home">Home</a>
    <a href="home.php" aria-label="Cart">Cart</a>
    <a href="#" aria-label="More options">More</a>
  </nav>
</header>

<?php if ($product && $price): ?>
  <!-- Show Cart Details -->
  <section class="cart-container" aria-label="Shopping cart details">
    <h1>Your Cart</h1>
    <?php if ($img): ?>
      <img src="<?php echo $img; ?>" alt="<?php echo $product; ?>" loading="lazy" />
    <?php endif; ?>
    <p><strong>Product:</strong> <?php echo $product; ?></p>
    <p class="price">₹<?php echo number_format((float)$price, 2); ?></p>
    <a href="cart1.php" class="btn-checkout" role="button">Order Now</a>
  </section>

<?php else: ?>
  <!-- Show Product List -->
  <section class="banner" aria-label="Homepage banner">
    Best Deals on Home Essentials
  </section>

  <main>
    <h2>Top 10 Home Essentials</h2>
    <div class="product-grid">

      <article class="product" tabindex="0" role="region" aria-label="Wooden Study Table, Price ₹5,999">
        <img src="images/home/Modern-Minimalist-Wooden-Study-Desk-with-Scandinavian-Inspired-Storage-Shelves-1.webp" alt="Wooden Study Table" loading="lazy" />
        <h3>Wooden Study Table</h3>
        <p>₹5,999</p>
        <a class="order-btn" href="cart1.php?product=Wooden%20Study%20Table&price=5999&img=images/home/Modern-Minimalist-Wooden-Study-Desk-with-Scandinavian-Inspired-Storage-Shelves-1.webp" role="button">Order Now</a>
      </article>

      <article class="product" tabindex="0" role="region" aria-label="King Size Bed, Price ₹15,499">
        <img src="images/home/51u6Ws-jtzL.jpg" alt="King Size Bed" loading="lazy" />
        <h3>King Size Bed</h3>
        <p>₹15,499</p>
        <a class="order-btn" href="home.php?product=King%20Size%20Bed&price=15499&img=images/home/51u6Ws-jtzL.jpg" role="button">Order Now</a>
      </article>

      <article class="product" tabindex="0" role="region" aria-label="Wall Clock, Price ₹799">
        <img src="images/home/W0046PA01_1.webp" alt="Wall Clock" loading="lazy" />
        <h3>Wall Clock</h3>
        <p>₹799</p>
        <a class="order-btn" href="home.php?product=Wall%20Clock&price=799&img=images/home/W0046PA01_1.webp" role="button">Order Now</a>
      </article>

      <article class="product" tabindex="0" role="region" aria-label="Decorative Vase, Price ₹1,199">
        <img src="images/home/S80622-05P.webp" alt="Decorative Vase" loading="lazy" />
        <h3>Decorative Vase</h3>
        <p>₹1,199</p>
        <a class="order-btn" href="home.php?product=Decorative%20Vase&price=1199&img=images/home/S80622-05P.webp" role="button">Order Now</a>
      </article>

      <article class="product" tabindex="0" role="region" aria-label="LED Ceiling Light, Price ₹2,499">
        <img src="images/home/51n-1i+aMTL._UF1000,1000_QL80_.jpg" alt="LED Ceiling Light" loading="lazy" />
        <h3>LED Ceiling Light</h3>
        <p>₹2,499</p>
        <a class="order-btn" href="home.php?product=LED%20Ceiling%20Light&price=2499&img=images/home/51n-1i+aMTL._UF1000,1000_QL80_.jpg" role="button">Order Now</a>
      </article>

      <article class="product" tabindex="0" role="region" aria-label="Cotton Bedsheet Set, Price ₹999">
        <img src="images/home/images.jpg" alt="Cotton Bedsheet Set" loading="lazy" />
        <h3>Cotton Bedsheet Set</h3>
        <p>₹999</p>
        <a class="order-btn" href="home.php?product=Cotton%20Bedsheet%20Set&price=999&img=images/home/images.jpg" role="button">Order Now</a>
      </article>

      <article class="product" tabindex="0" role="region" aria-label="Kitchen Organizer Rack, Price ₹1,299">
        <img src="images/home/T1_3f068e49-c59a-4704-b351-37461bcedb70.webp" alt="Kitchen Organizer Rack" loading="lazy" />
        <h3>Kitchen Organizer Rack</h3>
        <p>₹1,299</p>
        <a class="order-btn" href="home.php?product=Kitchen%20Organizer%20Rack&price=1299&img=images/home/T1_3f068e49-c59a-4704-b351-37461bcedb70.webp" role="button">Order Now</a>
      </article>

      <article class="product" tabindex="0" role="region" aria-label="Curtains (Set of 2), Price ₹899">
        <img src="images/home/71Xoopo7MXL._UF894,1000_QL80_.jpg" alt="Curtains Set of 2" loading="lazy" />
        <h3>Curtains (Set of 2)</h3>
        <p>₹899</p>
        <a class="order-btn" href="home.php?product=Curtains%20Set%20of%202&price=899&img=images/home/71Xoopo7MXL._UF894,1000_QL80_.jpg" role="button">Order Now</a>
      </article>

      <article class="product" tabindex="0" role="region" aria-label="Sofa Set (3+1+1), Price ₹25,999">
        <img src="images/home/3_1_1_seater_green_sofa_online_1.webp" alt="Sofa Set (3+1+1)" loading="lazy" />
        <h3>Sofa Set (3+1+1)</h3>
        <p>₹25,999</p>
        <a class="order-btn" href="home.php?product=Sofa%20Set%203-1-1&price=25999&img=images/home/3_1_1_seater_green_sofa_online_1.webp" role="button">Order Now</a>
      </article>

      <article class="product" tabindex="0" role="region" aria-label="Wooden Shoe Rack, Price ₹2,199">
        <img src="images/home/filaria-engineered-wood-shoe-rack-shoe-cabinet-slipper-stand-walnut-white-d-i-y-product-images-orvuz30vqmp-p602309336-0-202306101620.webp" alt="Wooden Shoe Rack" loading="lazy" />
        <h3>Wooden Shoe Rack</h3>
        <p>₹2,199</p>
        <a class="order-btn" href="home.php?product=Wooden%20Shoe%20Rack&price=2199&img=images/home/filaria-engineered-wood-shoe-rack-shoe-cabinet-slipper-stand-walnut-white-d-i-y-product-images-orvuz30vqmp-p602309336-0-202306101620.webp" role="button">Order Now</a>
      </article>

    </div>
  </main>
<?php endif; ?>

<footer>
  <p>© 2025 Flipkart Clone | Designed by You</p>
</footer>

</body>
</html>
