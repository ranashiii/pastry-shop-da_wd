<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cindy's Pastry Shop | Sign Up</title>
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
            <a href="login.php" class="header-account-link">Login</a>
            <a href="signup.php" class="header-account-link" aria-current="page">Sign Up</a>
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

    <div class="auth-eyebrow">Join Us</div>
    <h1>Sign Up</h1>
    <p class="auth-subtitle">Create an account to place orders faster.</p>

    <?php if (isset($_GET['error'])): ?>
      <p class="form-status error auth-status">
        <?php
          if ($_GET['error'] === 'emailtaken') {
            echo 'That email is already registered. Try logging in instead.';
          } elseif ($_GET['error'] === 'mismatch') {
            echo 'Passwords do not match.';
          } else {
            echo 'Something went wrong. Please try again.';
          }
        ?>
      </p>
    <?php endif; ?>

    <form method="POST" action="process_signup.php">

      <div class="form-group">
        <label for="firstName">First Name</label>
        <input type="text" id="firstName" name="firstName" placeholder="First Name" required>
      </div>

      <div class="form-group">
        <label for="lastName">Last Name</label>
        <input type="text" id="lastName" name="lastName" placeholder="Last Name" required>
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="you@example.com" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Password" required>
      </div>

      <div class="form-group">
        <label for="confirmPassword">Confirm Password</label>
        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm Password" required>
      </div>

      <button type="submit" name="btnSignup" class="btn btn-solid">Create Account</button>
    </form>

    <p class="auth-footer">
      Already have an account? <a href="login.php?role=customer" style="text-decoration: underline;">Log in here</a>.
    </p>

  </div>
</main>

<footer class="site-footer">
  <div class="container">&copy; 2026 Cindy's Pastry Shop. Baked fresh, ordered simple.</div>
</footer>

<script src="js/script.js?v=2"></script>
</body>
</html>