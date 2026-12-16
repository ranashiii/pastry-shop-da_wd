<?php
session_start();

require __DIR__ . '/db.php';

date_default_timezone_set('Asia/Manila');

$success = false;
$errorMessage = '';

$firstName = $lastName = $phone = $pickupDate = $pickupTime = '';

if (isset($_POST['btnSubmit'])) {
    $firstName   = trim($_POST['firstName'] ?? '');
    $lastName    = trim($_POST['lastName'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $pickupDate  = trim($_POST['pickupDate'] ?? '');
    $pickupTime  = trim($_POST['pickupTime'] ?? '');

    $cookiesType  = trim($_POST['cookiesType'] ?? '');
    $cookiesQty   = (int) ($_POST['cookiesQty'] ?? 0);
    $cookiesBox   = trim($_POST['cookiesBox'] ?? '');

    $browniesType = trim($_POST['browniesType'] ?? '');
    $browniesQty  = (int) ($_POST['browniesQty'] ?? 0);

    $bananaQty    = (int) ($_POST['bananaQty'] ?? 0);

    try {
        $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

        // Save the order to Supabase.
        $stmt = $pdo->prepare("
            INSERT INTO tblorders (
                userid,
                first_name,
                last_name,
                phone,
                pickup_date,
                pickup_time,
                cookies_type,
                cookies_qty,
                cookies_box,
                brownies_type,
                brownies_qty,
                banana_cake_qty
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            RETURNING orderid
        ");

        $stmt->execute([
            $userId,
            $firstName,
            $lastName,
            $phone,
            $pickupDate,
            $pickupTime,
            $cookiesType,
            $cookiesQty,
            (int) ($cookiesBox !== '' ? $cookiesBox : 0),
            $browniesType,
            $browniesQty,
            $bananaQty
        ]);

        $savedOrderId = $stmt->fetchColumn();
        $success = true;

    } catch (PDOException $e) {
        error_log('Order save failed: ' . $e->getMessage());
        $errorMessage = "We couldn't save your order. Please try again.";
    }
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