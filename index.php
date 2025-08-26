<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Flipkart Clone - Enhanced</title>
  
  <style>
    /* Reset */
    * {
      margin: 0; padding: 0; box-sizing: border-box;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f7fa;
      color: #333;
      line-height: 1.5;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Header */
    header {
      background: #2874f0;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 30px;
      flex-wrap: wrap;
      box-shadow: 0 3px 6px rgba(0,0,0,0.15);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .logo {
      font-weight: 900;
      font-size: 1.8rem;
      letter-spacing: 2px;
      cursor: pointer;
      user-select: none;
      text-shadow: 0 1px 3px rgba(0,0,0,0.3);
    }

    /* Search bar with icon */
    .search-container {
      position: relative;
      flex-grow: 1;
      max-width: 600px;
      margin: 10px 20px;
    }

    .search-container input[type="text"] {
      width: 100%;
      padding: 10px 40px 10px 15px;
      border-radius: 25px;
      border: none;
      font-size: 16px;
      outline: none;
      transition: box-shadow 0.3s ease;
      box-shadow: inset 0 0 5px rgba(255, 255, 255, 0.4);
      background-color: #3a76f0;
      color: white;
    }
    .search-container input[type="text"]::placeholder {
      color: #d0d7ff;
    }

    .search-container::after {
      content: "\1F50D"; /* magnifying glass emoji */
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 18px;
      color: #cdd9ff;
      pointer-events: none;
    }

    .search-container input[type="text"]:focus {
      box-shadow: 0 0 8px 3px #a0c4ff;
      background-color: #2f62d6;
    }

    nav {
      display: flex;
      gap: 18px;
    }
    nav a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      padding: 8px 14px;
      border-radius: 6px;
      transition: background-color 0.3s ease;
      user-select: none;
      box-shadow: 0 0 6px transparent;
    }
    nav a:hover, nav a:focus {
      background-color: rgba(255, 255, 255, 0.25);
      box-shadow: 0 0 8px rgba(255,255,255,0.6);
      outline: none;
    }

    /* Categories */
    .categories {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 15px;
      padding: 30px 15px 20px;
      background: #fefefe;
      box-shadow: 0 2px 8px rgba(0,0,0,0.07);
      border-radius: 12px;
      max-width: 1100px;
      margin: 30px auto 20px;
    }

    .category-card {
      background: linear-gradient(135deg, #5a86ff, #1b43d1);
      color: white;
      padding: 14px 28px;
      border-radius: 40px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
      box-shadow: 0 4px 10px rgba(27, 67, 209, 0.4);
      cursor: pointer;
      transition: background 0.35s ease, transform 0.2s ease;
      user-select: none;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 14px;
      min-width: 110px;
      justify-content: center;
      text-decoration: none;
    }

    .category-card:hover, .category-card:focus {
      background: linear-gradient(135deg, #1b43d1, #5a86ff);
      transform: translateY(-4px);
      box-shadow: 0 8px 20px rgba(27, 67, 209, 0.7);
      outline: none;
    }

    /* Product Section */
    main {
      max-width: 1200px;
      margin: 20px auto 80px;
      padding: 0 15px 50px;
      flex-grow: 1;
    }

    main h2 {
      font-weight: 700;
      font-size: 2.5rem;
      text-align: center;
      margin-bottom: 40px;
      color: #2874f0;
      text-shadow: 0 1px 3px rgba(40,116,240,0.4);
    }

    /* Product grid */
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      gap: 30px;
    }

    .product {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
      padding: 20px;
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
    }
    .product:hover, .product:focus-within {
      transform: translateY(-8px);
      box-shadow: 0 18px 30px rgba(0, 0, 0, 0.12);
      outline: none;
    }

    .product img {
      height: 180px;
      object-fit: contain;
      margin-bottom: 20px;
      border-radius: 12px;
      transition: transform 0.3s ease;
    }

    .product:hover img {
      transform: scale(1.05);
    }

    .product h3 {
      font-size: 1.25rem;
      margin-bottom: 12px;
      font-weight: 700;
      color: #1a1a1a;
      user-select: none;
    }

    .product p {
      color: #388e3c;
      font-weight: 700;
      font-size: 1.1rem;
      margin-bottom: 20px;
      user-select: none;
    }

    /* Order Button */
    .order-btn {
      background-color: #2874f0;
      color: white;
      border-radius: 25px;
      padding: 12px 0;
      font-size: 16px;
      font-weight: 700;
      border: none;
      cursor: pointer;
      text-decoration: none;
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
      user-select: none;
      box-shadow: 0 4px 12px rgba(40,116,240,0.45);
    }

    .order-btn:hover, .order-btn:focus {
      background-color: #1c5dbd;
      box-shadow: 0 6px 18px rgba(28, 93, 189, 0.7);
      transform: translateY(-3px);
      outline: none;
    }

    /* Banner */
    .banner {
      background: linear-gradient(135deg, #f9d005ff, #ff4b2b);
      color: white;
      padding: 70px 20px 80px;
      text-align: center;
      position: relative;
      overflow: hidden;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
      border-radius: 20px;
      max-width: 1100px;
      margin: 40px auto 60px;
      user-select: none;
    }

    .banner h1 {
      font-size: 3.5rem;
      font-weight: 900;
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 15px;
      text-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }

    .banner p {
      font-size: 1.6rem;
      font-weight: 600;
      color: #fff6b3;
      margin-bottom: 35px;
      text-shadow: 0 1px 2px rgba(0,0,0,0.15);
    }

    .highlight {
      color: #fff700;
      font-weight: 800;
      text-shadow: 0 1px 2px #d1d100;
    }

    .banner .btn {
      background-color: #fff;
      color: #3683beff;
      border-radius: 40px;
      font-weight: 700;
      font-size: 1.3rem;
      padding: 18px 50px;
      border: none;
      cursor: pointer;
      box-shadow: 0 6px 18px rgba(55, 131, 190, 0.5);
      transition: all 0.4s ease;
      user-select: none;
      text-decoration: none;
      display: inline-block;
    }
    .banner .btn:hover, .banner .btn:focus {
      background-color: transparent;
      color: white;
      border: 2px solid white;
      box-shadow: 0 10px 30px rgba(255, 255, 255, 0.7);
      outline: none;
      transform: scale(1.05);
    }

    /* Footer */
    footer {
      background-color: #2c3e50;
      color: #ecf0f1;
      text-align: center;
      padding: 20px 15px;
      font-size: 0.95rem;
      box-shadow: 0 -2px 10px rgba(0,0,0,0.15);
      user-select: none;
      margin-top: auto;
    }

    /* Responsive */
    @media (max-width: 900px) {
      .banner h1 {
        font-size: 2.6rem;
      }
      .banner p {
        font-size: 1.3rem;
      }
      main h2 {
        font-size: 2rem;
      }
      .categories {
        gap: 12px;
        padding: 20px 10px;
      }
    }

    @media (max-width: 600px) {
      header {
        justify-content: center;
      }
      .logo {
        flex-basis: 100%;
        text-align: center;
        margin-bottom: 10px;
      }
      .search-container {
        max-width: 100%;
        margin: 10px 0;
      }
      nav {
        flex-basis: 100%;
        justify-content: center;
        gap: 15px;
        margin-top: 10px;
      }
      main {
        margin: 15px 10px 70px;
        padding: 0 10px;
      }
      .product-grid {
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 20px;
      }
      .banner {
        padding: 50px 15px 60px;
        border-radius: 12px;
      }
      .banner h1 {
        font-size: 2.2rem;
      }
      .banner p {
        font-size: 1rem;
      }
      .banner .btn {
        font-size: 1rem;
        padding: 14px 35px;
      }
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">Flipkart</div>
    <div class="search-container">
      <input type="text" placeholder="Search for products, brands and more" />
    </div>
    <nav>
      <a href="register.php" tabindex="0">Login</a>
      <a href="cart.php" tabindex="0">Cart</a>
      <a href="more.html" tabindex="0">More</a>
    </nav>
  </header>

  <section class="categories">
    <a href="mobile.php" class="category-card" tabindex="0">Mobiles</a>
    <a href="Electronics.php" class="category-card" tabindex="0">Electronics</a>
    <a href="fashion.php" class="category-card" tabindex="0">Fashion</a>
    <a href="Home.php" class="category-card" tabindex="0">Home</a>
    <a href="Appliances.php" class="category-card" tabindex="0">Appliances</a>
    <a href="Grocery.php" class="category-card" tabindex="0">Grocery</a>
  </section>

  <main>
   <style>
  .product-grid {
    display: flex;
    gap: 20px;
    overflow-x: auto;
    padding-bottom: 10px;
    scroll-behavior: smooth;
  }

  .product {
    min-width: 240px;
    flex-shrink: 0;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
    padding: 20px;
    text-align: center;
  }
</style>

<div class="product-grid">
  <div class="product" tabindex="0">
    <img src="images/mobiles/smartphone.jpg" alt="Smartphone" />
    <h3>Smartphone</h3>
    <p>₹15,999</p>
    <a href="cart.php?product=Smartphone&price=15999" class="order-btn" tabindex="0">Order Now</a>
  </div>
  <div class="product" tabindex="0">
    <img src="images/mobiles/Laptop.webp" alt="Laptop" />
    <h3>Laptop</h3>
    <p>₹45,000</p>
    <a href="cart.php?product=Laptop&price=45000" class="order-btn" tabindex="0">Order Now</a>
  </div>
  <div class="product" tabindex="0">
    <img src="images/headphone/Headphones.webp" alt="Headphones" />
    <h3>Headphones</h3>
    <p>₹999</p>
    <a href="cart.php?product=Headphones&price=999" class="order-btn" tabindex="0">Order Now</a>
  </div>
  <div class="product" tabindex="0">
    <img src="tv.avif" alt="TV" />
    <h3>TV</h3>
    <p>₹30,000</p>
    <a href="cart.php?product=TV&price=30000" class="order-btn" tabindex="0">Order Now</a>
  </div>
</div>

    </div>
  </main>

  <div class="banner" role="region" aria-label="Big Discounts Banner">
    <h1>Big Discounts Everywhere!</h1>
    <p>Up to <span class="highlight">70% OFF</span> on every single item. Limited Time Only!</p>
    <a href="mobile.php" class="btn" tabindex="0">Shop Now</a>
  </div>

  <footer>
    <p>© 2025 Flipkart Clone | Designed by You</p>
  </footer>

</body>
</html>
