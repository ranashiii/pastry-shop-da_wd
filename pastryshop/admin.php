<?php
session_start();
date_default_timezone_set('Asia/Manila');

// Admin lang ang pwede dito
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?role=admin");
    exit;
}

// SAMPLE DATA lang ito para sa UI. Papalitan natin ng totoong orders mamaya.
// 'ordered_at' = kailan nag-order ang customer (timestamp)
$orders = [
    ['name' => 'Juan Dela Cruz', 'phone' => '0917 123 4567', 'ordered_at' => '2026-12-07 09:15:00',
     'date' => '2026-12-10', 'time' => '10:00',
     'cookies' => 'Biscoff, Red Velvet (Box of 4)', 'brownies' => '', 'banana' => ''],
    ['name' => 'Maria Santos', 'phone' => '0918 765 4321', 'ordered_at' => '2026-12-07 13:42:00',
     'date' => '2026-12-11', 'time' => '14:30',
     'cookies' => '', 'brownies' => 'Brownies w/ Nuts x 6', 'banana' => '1'],
    ['name' => 'Ana Reyes', 'phone' => '0999 222 3333', 'ordered_at' => '2026-12-07 20:05:00',
     'date' => '2026-12-12', 'time' => '09:00',
     'cookies' => 'Classic x 10', 'brownies' => 'Brownies x 4', 'banana' => '2'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cindy's Pastry Shop | Admin Orders</title>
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
      <p class="subtitle">Sample data lang ito para sa preview ng page.</p>
    </div>
  </div>

  <div class="container">

    <div class="admin-summary">
      <div class="admin-stat"><strong><?php echo count($orders); ?></strong> Total orders</div>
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
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $i => $o): ?>
          <tr>
            <td><?php echo $i + 1; ?></td>
            <td><?php echo htmlspecialchars($o['name']); ?></td>
            <td><?php echo htmlspecialchars($o['phone']); ?></td>
            <td><?php echo htmlspecialchars(date('M j, Y g:i A', strtotime($o['ordered_at']))); ?></td>
            <td><?php echo htmlspecialchars($o['date']); ?></td>
            <td><?php echo htmlspecialchars($o['time']); ?></td>
            <td><?php echo $o['cookies']  !== '' ? htmlspecialchars($o['cookies'])  : '&mdash;'; ?></td>
            <td><?php echo $o['brownies'] !== '' ? htmlspecialchars($o['brownies']) : '&mdash;'; ?></td>
            <td><?php echo $o['banana']   !== '' ? htmlspecialchars($o['banana'])   : '&mdash;'; ?></td>
          </tr>
          <?php endforeach; ?>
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