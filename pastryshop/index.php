<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cindy's Pastry Shop | Home</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>

<header class="site-header">
  <div class="header-inner">
    <a href="index.php" class="logo">Cindy's Pastry</a>

    <nav class="main-nav" aria-label="Primary">
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li class="nav-account">
            <?php if (isset($_SESSION['user_id'])): ?>
              <span class="header-account-name">Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?></span>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
              <a href="admin.php" class="header-account-link">Admin Orders</a>
            <?php else: ?>
              <a href="my_orders.php" class="header-account-link">My Orders</a>
            <?php endif; ?>
            <a href="logout.php" class="header-account-link">Logout</a>
          <?php else: ?>
            <a href="login.php" class="header-account-link">Login</a>
            <a href="signup.php" class="header-account-link">Sign Up</a>
          <?php endif; ?>
        </li>
      </ul>
    </nav>


    <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
      <span></span>
    </button>
  </div>
</header>

<main>
  <section class="hero">
    <div class="hero-image">
      <img src="images/cookieshp.png" alt="A box of assorted fresh-baked cookies, including double chocolate, red velvet, and biscoff flavors">
    </div>

    <div class="hero-copy">
      <h1>Cindy's Pastry Shop</h1>
      <p>Welcome to Cindy's Pastry Shop, where freshly baked treats are made with care and passion. We offer delicious homemade pastries that are perfect for everyday cravings, snacks, gifts, and special occasions.</p>
      <div class="hero-actions">
        <a href="products.php" class="btn" id="view-products-btn">View Products</a>
        <a href="order.php" class="btn btn-solid" id="order-now-btn">Order Now</a>
      </div>
    </div>
  </section>
</main>

<footer class="site-footer">
  <div class="container">&copy; 2026 Cindy's Pastry Shop. Baked fresh, ordered simple.</div>
</footer>

<script src="js/script.js"></script>
</body>
</html>