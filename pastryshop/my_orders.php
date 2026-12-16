<?php
session_start();
require __DIR__ . '/db.php';

date_default_timezone_set('Asia/Manila');

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?role=customer");
    exit;
}

// Redirect admin to admin dashboard
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: admin.php");
    exit;
}

$userId = (int) $_SESSION['user_id'];
$feedback = '';
$errorMsg = '';

// Handle customer cancellation (only allowed while status is 'pending')
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel_order') {
    $orderId = (int) ($_POST['order_id'] ?? 0);

    if ($orderId > 0) {
        try {
            $stmt = $pdo->prepare("CALL sp_cancel_order(?, ?)");
            $stmt->execute([$orderId, $userId]);
            $feedback = "Order #{$orderId} has been cancelled.";
        } catch (PDOException $e) {
            if ($e->getCode() === 'PS001') {
                $errorMsg = "Order #{$orderId} can no longer be cancelled (it may already be preparing or completed).";
            } else {
                error_log('Cancel failed: ' . $e->getMessage());
                $errorMsg = "Something went wrong. Please try again.";
            }
        }
    }
}

$statusLabels = [
    'pending'          => 'Pending',
    'preparing'        => 'Preparing',
    'ready_for_pickup' => 'Ready for Pickup',
    'completed'        => 'Completed',
    'cancelled'        => 'Cancelled'
];

// Fetch only this customer's orders
try {
    $stmt = $pdo->prepare("
        SELECT *
        FROM tblorders
        WHERE userid = ?
        ORDER BY ordered_at DESC, orderid DESC
    ");
    $stmt->execute([$userId]);
    $myOrders = $stmt->fetchAll();
} catch (PDOException $e) {
    $myOrders = [];
    error_log('My orders fetch failed: ' . $e->getMessage());
    $errorMsg = "Could not load your orders. Please try again.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cindy's Pastry Shop | My Orders</title>
<link rel="stylesheet" href="css/styles.css">
<style>
  .my-orders-top { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; }
  .status-badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 0.82rem; font-weight: 600; background: #f2ece6; }
  .status-pending { background: #fff4db; color: #7a5200; }
  .status-preparing, .status-ready_for_pickup { background: #e3f0ff; color: #194d8a; }
  .status-completed { background: #e6f6e6; color: #1f5c1f; }
  .status-cancelled { background: #fde8e8; color: #8f1d1d; }
  .btn-cancel { padding: 5px 10px; border: 1px solid #a63232; background: #fff; color: #a63232; border-radius: 5px; cursor: pointer; font-size: 0.82rem; }
  .btn-cancel:hover { background: #a63232; color: #fff; }
  .notice-ok { padding: 10px 14px; background: #eef7ee; border: 1px solid #b7dfb7; color: #235c23; border-radius: 6px; margin-bottom: 16px; }
  .notice-err { padding: 10px 14px; background: #fde8e8; border: 1px solid #f2b8b8; color: #8f1d1d; border-radius: 6px; margin-bottom: 16px; }
</style>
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
          <span class="header-account-name">Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?></span>
          <a href="my_orders.php" class="header-account-link" aria-current="page">My Orders</a>
          <a href="logout.php" class="header-account-link">Logout</a>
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
      <h1>My Orders</h1>
      <p class="subtitle">Track your pickup schedules and current order status.</p>
    </div>
  </div>

  <div class="container">

    <?php if ($feedback !== ''): ?>
      <div class="notice-ok"><?php echo htmlspecialchars($feedback); ?></div>
    <?php endif; ?>

    <?php if ($errorMsg !== ''): ?>
      <div class="notice-err"><?php echo htmlspecialchars($errorMsg); ?></div>
    <?php endif; ?>

    <div class="my-orders-top">
      <p>Showing <strong><?php echo count($myOrders); ?></strong> order(s) for your account.</p>
      <a href="order.php" class="btn btn-solid">Place New Order</a>
    </div>

    <div class="table-wrap">
      <table class="orders-table">
        <thead>
          <tr>
            <th>Order #</th>
            <th>Ordered On</th>
            <th>Pickup Date</th>
            <th>Pickup Time</th>
            <th>Cookies</th>
            <th>Brownies</th>
            <th>Banana Bread</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($myOrders)): ?>
            <tr>
              <td colspan="9">You haven't placed any orders yet.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($myOrders as $o): ?>
              <?php
                $cookiesSummary = '';
                if (!empty($o['cookies_type'])) {
                    $cookiesSummary = $o['cookies_type'];
                    if ((int) $o['cookies_box'] > 0) {
                        $cookiesSummary .= " (Box of " . $o['cookies_box'] . ")";
                    } elseif ((int) $o['cookies_qty'] > 0) {
                        $cookiesSummary .= " x " . $o['cookies_qty'];
                    }
                }

                $browniesSummary = '';
                if (!empty($o['brownies_type'])) {
                    $browniesSummary = $o['brownies_type'];
                    if ((int) $o['brownies_qty'] > 0) {
                        $browniesSummary .= " x " . $o['brownies_qty'];
                    }
                }

                $statusVal   = $o['status'] ?? 'pending';
                $statusLabel = $statusLabels[$statusVal] ?? ucfirst($statusVal);
              ?>
              <tr>
                <td>#<?php echo (int) $o['orderid']; ?></td>
                <td><?php echo $o['ordered_at'] ? htmlspecialchars(date('M j, Y g:i A', strtotime($o['ordered_at']))) : '&mdash;'; ?></td>
                <td><?php echo htmlspecialchars($o['pickup_date']); ?></td>
                <td><?php echo htmlspecialchars(substr((string) $o['pickup_time'], 0, 5)); ?></td>
                <td><?php echo $cookiesSummary !== '' ? htmlspecialchars($cookiesSummary) : '&mdash;'; ?></td>
                <td><?php echo $browniesSummary !== '' ? htmlspecialchars($browniesSummary) : '&mdash;'; ?></td>
                <td><?php echo (int) $o['banana_cake_qty'] > 0 ? (int) $o['banana_cake_qty'] : '&mdash;'; ?></td>
                <td>
                  <span class="status-badge status-<?php echo htmlspecialchars($statusVal); ?>">
                    <?php echo htmlspecialchars($statusLabel); ?>
                  </span>
                </td>
                <td>
                  <?php if ($statusVal === 'pending'): ?>
                    <form method="POST" onsubmit="return confirm('Cancel Order #<?php echo (int) $o['orderid']; ?>?');">
                      <input type="hidden" name="action" value="cancel_order">
                      <input type="hidden" name="order_id" value="<?php echo (int) $o['orderid']; ?>">
                      <button type="submit" class="btn-cancel">Cancel</button>
                    </form>
                  <?php else: ?>
                    &mdash;
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>
</main>

<footer class="site-footer">
  <div class="container">&copy; 2026 Cindy's Pastry Shop. Baked fresh, ordered simple.</div>
</footer>

<script src="js/script.js"></script>
</body>
</html>