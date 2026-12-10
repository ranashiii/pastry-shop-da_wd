<?php
session_start();

// Kailangang naka-login para mag-order
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?role=customer&redirect=order.php");
    exit;
}

// Customer lang ang pwedeng mag-order. Ibabalik si admin sa admin page.
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cindy's Pastry Shop | Order Form</title>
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
      <h1>Order Form</h1>
      <p class="subtitle">Leave a field blank if it's not applicable to your order.</p>
    </div>
  </div>

  <div class="container">

    <div class="order-note">
      <strong>Available cookie flavors:</strong>
      <ul>
        <li>Classic Cookies</li>
        <li>Cookies &amp; Cream</li>
        <li>S'mores</li>
        <li>Biscoff</li>
        <li>Double Choco</li>
        <li>Rocky Road</li>
        <li>Red Velvet</li>
      </ul>
    </div>

    <form id="order-form" class="order-form" method="POST" action="process_order.php" novalidate>
      <div class="form-col">
        <div class="form-group">
          <label for="first-name">Name <span class="req">*</span></label>
          <div class="name-row">
            <input type="text" id="first-name" name="firstName" placeholder="First Name" required>
            <input type="text" id="last-name" name="lastName" placeholder="Last Name" required>
          </div>
        </div>

        <div class="form-group">
          <label for="phone">Phone Number <span class="req">*</span></label>
          <input type="tel" id="phone" name="phone" placeholder="Phone Number" required>
        </div>

        <div class="form-group">
          <label for="pickup-date">Date picking up order <span class="req">*</span></label>
          <input type="date" id="pickup-date" name="pickupDate" required>
        </div>

        <div class="form-group">
          <label for="pickup-time">Pickup Time <span class="req">*</span></label>
          <input type="time" id="pickup-time" name="pickupTime" required>
        </div>
      </div>

      <div class="form-col">
        <fieldset>
          <legend>Cookies</legend>

          <div class="item-row">
            <div>
              <label for="cookies-type">Cookies Type</label>
              <input type="text" id="cookies-type" name="cookiesType" placeholder="Enter your order">
              <small>For mix &amp; match boxes, list each flavor separated by a comma.</small>
            </div>
            <div>
              <label for="cookies-qty">Quantity <small>(per piece)</small></label>
              <input type="number" id="cookies-qty" name="cookiesQty" placeholder="Quantity" min="0">
            </div>
            <div>
              <label for="cookies-box">Box of</label>
              <select id="cookies-box" name="cookiesBox">
                <option value="">&mdash;</option>
                <option value="4">Box of 4</option>
                <option value="6">Box of 6</option>
              </select>
            </div>
          </div>
        </fieldset>

        <fieldset>
          <legend>Brownies</legend>

          <div class="item-row two-col">
            <div>
              <label for="brownies-type">Brownies Type</label>
              <input type="text" id="brownies-type" name="browniesType" placeholder="Enter your order">
            </div>
            <div>
              <label for="brownies-qty">Quantity <small>(per piece)</small></label>
              <input type="number" id="brownies-qty" name="browniesQty" placeholder="Quantity" min="0">
            </div>
          </div>
        </fieldset>

        <fieldset>
          <legend>Banana Bread</legend>

          <div class="item-row two-col" style="grid-template-columns: 1fr;">
            <div>
              <label for="banana-qty">Quantity</label>
              <input type="number" id="banana-qty" name="bananaQty" placeholder="Quantity" min="0">
            </div>
          </div>
        </fieldset>
      </div>

      <div class="form-actions">
        <button type="submit" name="btnSubmit" class="btn btn-solid">Submit Order</button>
        <span id="form-error" class="form-status error" role="status" aria-live="polite"></span>
      </div>

    </form>
  </div>
</main>

<footer class="site-footer">
  <div class="container">&copy; 2026 Cindy's Pastry Shop. Baked fresh, ordered simple.</div>
</footer>

<script src="js/script.js?v=2"></script>
</body>
</html>