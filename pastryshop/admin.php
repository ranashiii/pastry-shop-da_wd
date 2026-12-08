<?php
session_start();
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?role=admin");
    exit;
}

if (!isset($_SESSION['orders']) || !is_array($_SESSION['orders'])) {
    $_SESSION['orders'] = [
        [
            'id'         => 'ORD-1001',
            'name'       => 'Juan Dela Cruz',
            'phone'      => '0917 123 4567',
            'ordered_at' => '2026-12-07 09:15:00',
            'date'       => '2026-12-10',
            'time'       => '10:00',
            'cookies'    => 'Biscoff, Red Velvet (Box of 4)',
            'brownies'   => '',
            'banana'     => '',
            'status'     => 'Pending'
        ],
        [
            'id'         => 'ORD-1002',
            'name'       => 'Maria Santos',
            'phone'      => '0918 765 4321',
            'ordered_at' => '2026-12-07 13:42:00',
            'date'       => '2026-12-11',
            'time'       => '14:30',
            'cookies'    => '',
            'brownies'   => 'Brownies w/ Nuts x 6',
            'banana'     => '1',
            'status'     => 'Preparing'
        ],
        [
            'id'         => 'ORD-1003',
            'name'       => 'Ana Reyes',
            'phone'      => '0999 222 3333',
            'ordered_at' => '2026-12-07 20:05:00',
            'date'       => '2026-12-12',
            'time'       => '09:00',
            'cookies'    => 'Classic x 10',
            'brownies'   => 'Brownies x 4',
            'banana'     => '2',
            'status'     => 'Completed'
        ]
    ];
}

$allowedStatuses = ['Pending', 'Preparing', 'Ready for Pickup', 'Completed', 'Cancelled'];
$feedback = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action  = $_POST['action'] ?? '';
    $orderId = $_POST['order_id'] ?? '';

    if ($action === 'update_status' && $orderId !== '') {
        $newStatus = $_POST['status'] ?? 'Pending';
        if (in_array($newStatus, $allowedStatuses, true)) {
            foreach ($_SESSION['orders'] as &$order) {
                if (($order['id'] ?? '') === $orderId) {
                    $order['status'] = $newStatus;
                    $feedback = "Order {$orderId} status updated to {$newStatus}.";
                    break;
                }
            }
            unset($order);
        }
    } elseif ($action === 'delete_order' && $orderId !== '') {
        foreach ($_SESSION['orders'] as $index => $order) {
            if (($order['id'] ?? '') === $orderId) {
                array_splice($_SESSION['orders'], $index, 1);
                $feedback = "Order {$orderId} removed.";
                break;
            }
        }
    }
}

$orders = $_SESSION['orders'];
$filterStatus = $_GET['status'] ?? 'All';
$searchQuery  = trim($_GET['q'] ?? '');

$pendingCount   = 0;
$preparingCount = 0;
$completedCount = 0;

foreach ($orders as $o) {
    $st = $o['status'] ?? 'Pending';
    if ($st === 'Pending') $pendingCount++;
    elseif ($st === 'Preparing' || $st === 'Ready for Pickup') $preparingCount++;
    elseif ($st === 'Completed') $completedCount++;
}

$filteredOrders = array_values(array_filter($orders, function ($o) use ($filterStatus, $searchQuery) {
    if ($filterStatus !== 'All' && ($o['status'] ?? 'Pending') !== $filterStatus) {
        return false;
    }
    if ($searchQuery !== '') {
        $haystack = strtolower(
            ($o['id'] ?? '') . ' ' .
            ($o['name'] ?? '') . ' ' .
            ($o['phone'] ?? '') . ' ' .
            ($o['cookies'] ?? '') . ' ' .
            ($o['brownies'] ?? '')
        );
        if (strpos($haystack, strtolower($searchQuery)) === false) {
            return false;
        }
    }
    return true;
}));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cindy's Pastry Shop | Admin Orders</title>
<link rel="stylesheet" href="css/styles.css">
<style>
  .admin-controls { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; }
  .status-tabs { display: flex; flex-wrap: wrap; gap: 8px; }
  .status-tab { padding: 6px 12px; border: 1px solid #d4c7bc; border-radius: 6px; text-decoration: none; color: inherit; font-size: 0.88rem; }
  .status-tab.active { background: #3d2c23; color: #fff; border-color: #3d2c23; }
  .search-box { display: flex; gap: 6px; }
  .search-box input { padding: 6px 10px; border: 1px solid #d4c7bc; border-radius: 6px; }
  .action-row { display: flex; gap: 6px; align-items: center; }
  .action-row select { padding: 5px 8px; border: 1px solid #d4c7bc; border-radius: 5px; }
  .btn-action { padding: 5px 10px; border: 1px solid #3d2c23; background: #3d2c23; color: #fff; border-radius: 5px; cursor: pointer; font-size: 0.82rem; }
  .btn-delete { padding: 5px 10px; border: 1px solid #a63232; background: #fff; color: #a63232; border-radius: 5px; cursor: pointer; font-size: 0.82rem; }
  .status-badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; background: #f2ece6; }
  .admin-feedback { padding: 10px 14px; background: #eef7ee; border: 1px solid #b7dfb7; color: #235c23; border-radius: 6px; margin-bottom: 16px; }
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
      <h1>Admin: Orders</h1>
      <p class="subtitle">Manage incoming customer orders, update statuses, and track pickup schedules.</p>
    </div>
  </div>

  <div class="container">

    <?php if ($feedback !== ''): ?>
      <div class="admin-feedback"><?php echo htmlspecialchars($feedback); ?></div>
    <?php endif; ?>

    <div class="admin-summary">
      <div class="admin-stat"><strong><?php echo count($orders); ?></strong> Total orders</div>
      <div class="admin-stat"><strong><?php echo $pendingCount; ?></strong> Pending</div>
      <div class="admin-stat"><strong><?php echo $preparingCount; ?></strong> In Progress</div>
      <div class="admin-stat"><strong><?php echo $completedCount; ?></strong> Completed</div>
    </div>

    <div class="admin-controls">
      <div class="status-tabs">
        <?php foreach (array_merge(['All'], $allowedStatuses) as $st): ?>
          <a href="admin.php?status=<?php echo urlencode($st); ?>&q=<?php echo urlencode($searchQuery); ?>"
             class="status-tab <?php echo $filterStatus === $st ? 'active' : ''; ?>">
            <?php echo htmlspecialchars($st); ?>
          </a>
        <?php endforeach; ?>
      </div>

      <form method="GET" class="search-box">
        <input type="hidden" name="status" value="<?php echo htmlspecialchars($filterStatus); ?>">
        <input type="text" name="q" placeholder="Search name, phone, item..." value="<?php echo htmlspecialchars($searchQuery); ?>">
        <button type="submit" class="btn-action">Search</button>
      </form>
    </div>

    <div class="table-wrap">
      <table class="orders-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Ordered On</th>
            <th>Pickup Date</th>
            <th>Pickup Time</th>
            <th>Cookies</th>
            <th>Brownies</th>
            <th>Banana Bread (qty)</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($filteredOrders)): ?>
            <tr>
              <td colspan="11">No orders found.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($filteredOrders as $i => $o): ?>
            <tr>
              <td><?php echo $i + 1; ?></td>
              <td><?php echo htmlspecialchars($o['name']); ?></td>
              <td><?php echo htmlspecialchars($o['phone']); ?></td>
              <td><?php echo htmlspecialchars(date('M j, Y g:i A', strtotime($o['ordered_at']))); ?></td>
              <td><?php echo htmlspecialchars($o['date']); ?></td>
              <td><?php echo htmlspecialchars($o['time']); ?></td>
              <td><?php echo ($o['cookies'] ?? '')  !== '' ? htmlspecialchars($o['cookies'])  : '&mdash;'; ?></td>
              <td><?php echo ($o['brownies'] ?? '') !== '' ? htmlspecialchars($o['brownies']) : '&mdash;'; ?></td>
              <td><?php echo ($o['banana'] ?? '')   !== '' ? htmlspecialchars($o['banana'])   : '&mdash;'; ?></td>
              <td><span class="status-badge"><?php echo htmlspecialchars($o['status'] ?? 'Pending'); ?></span></td>
              <td>
                <div class="action-row">
                  <form method="POST" class="action-row">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($o['id']); ?>">
                    <select name="status">
                      <?php foreach ($allowedStatuses as $opt): ?>
                        <option value="<?php echo htmlspecialchars($opt); ?>" <?php echo (($o['status'] ?? 'Pending') === $opt) ? 'selected' : ''; ?>>
                          <?php echo htmlspecialchars($opt); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn-action">Save</button>
                  </form>
                  <form method="POST" onsubmit="return confirm('Delete this order?');">
                    <input type="hidden" name="action" value="delete_order">
                    <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($o['id']); ?>">
                    <button type="submit" class="btn-delete">Delete</button>
                  </form>
                </div>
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
