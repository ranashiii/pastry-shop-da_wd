<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cindy's Pastry Shop | Login</title>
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
            <a href="logout.php" class="header-account-link">Logout</a>
          <?php else: ?>
            <a href="login.php" class="header-account-link" aria-current="page">Login</a>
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

<main class="auth-page">
  <div class="auth-card">
    <div class="auth-eyebrow">Welcome Back</div>
    <h1>Login</h1>
    <p class="auth-subtitle">Sign in to your Cindy's Pastry account.</p>

    <?php if (isset($_GET['redirect']) && $_GET['redirect'] === 'order.php' && !isset($_GET['error']) && !isset($_GET['registered'])): ?>
      <p class="form-status auth-status" style="color: var(--brown-mid);">Please log in to place your order.</p>
    <?php endif; ?>

    <?php if (isset($_GET['registered'])): ?>
      <p class="form-status success auth-status">Account created! You may now log in.</p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
      <p class="form-status error auth-status">Incorrect email or password.</p>
    <?php endif; ?>

    <form method="POST" action="process_login.php">
      <input type="hidden" name="redirect" value="<?php echo isset($_GET['redirect']) ? htmlspecialchars($_GET['redirect']) : 'order.php'; ?>">

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="you@example.com" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Password" required>
      </div>

      <button type="submit" name="btnLogin" class="btn btn-solid">Login</button>
    </form>

    <p class="auth-footer">
      Don't have an account? <a href="signup.php" style="text-decoration: underline;">Sign up here</a>.
    </p>
  </div>
</main>

<footer class="site-footer">
  <div class="container">&copy; 2026 Cindy's Pastry Shop. Baked fresh, ordered simple.</div>
</footer>

<script src="js/script.js?v=2"></script>
</body>
</html>