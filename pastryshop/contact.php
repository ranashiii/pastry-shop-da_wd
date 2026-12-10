<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cindy's Pastry Shop | Contact</title>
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
  <div class="page-band">
    <div class="container">
      <h1>Contact Us</h1>
    </div>
  </div>

  <div class="container">
    <div class="info-panel">
      <p>Have questions, want to place an order, or need more information about our products? Feel free to contact us!</p>

      <dl class="contact-details">
        <div><dt>Phone:</dt> <dd>0994 136 5673</dd></div>
        <div><dt>Facebook:</dt> <dd>Cindy Amatorio</dd></div>
      </dl>

      <p>For orders and inquiries, you may contact us through our phone number or Facebook page. We'd be happy to assist you with your pastry needs!</p>
    </div>

    <div style="padding-bottom: 60px;">
      <a href="order.php" class="btn btn-solid">Go to Order Form</a>
    </div>
  </div>
</main>

<footer class="site-footer">
  <div class="container">&copy; 2026 Cindy's Pastry Shop. Baked fresh, ordered simple.</div>
</footer>

<script src="js/script.js"></script>
</body>
</html>