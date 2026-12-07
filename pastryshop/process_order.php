<?php
// Handles the order form submitted from order.php
// Super Global used: $_POST
// Walang database: ipinapakita lang ang confirmation, hindi sine-save.

$success = false;
$errorMessage = '';

$firstName = $phone = $pickupDate = $pickupTime = '';

if (isset($_POST['btnSubmit'])) {
    $firstName  = $_POST['firstName'];
    $phone      = $_POST['phone'];
    $pickupDate = $_POST['pickupDate'];
    $pickupTime = $_POST['pickupTime'];

    $success = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cindy's Pastry Shop | Order Confirmation</title>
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
      </ul>
    </nav>
  </div>
</header>

<main>
  <div class="container" style="padding: 60px 40px;">
    <div class="confirmation-panel">
      <?php if ($success): ?>
        <div class="confirmation-check" aria-hidden="true">&#10003;</div>
        <h2>Order Complete!</h2>
        <p>Thank you, <?php echo htmlspecialchars($firstName); ?>! Your order has been received for pickup on
           <?php echo htmlspecialchars($pickupDate); ?> at <?php echo htmlspecialchars($pickupTime); ?>.
           We'll reach you at <?php echo htmlspecialchars($phone); ?> if we need anything else.</p>
      <?php else: ?>
        <h2>Something went wrong</h2>
        <p><?php echo htmlspecialchars($errorMessage ?: "We couldn't save your order. Please try again."); ?></p>
      <?php endif; ?>
      <a href="order.php" class="btn">Place Another Order</a>
    </div>
  </div>
</main>

<footer class="site-footer">
  <div class="container">&copy; 2026 Cindy's Pastry Shop. Baked fresh, ordered simple.</div>
</footer>

</body>
</html>