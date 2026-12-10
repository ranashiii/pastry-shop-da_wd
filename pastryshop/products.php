<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cindy's Pastry Shop | Products</title>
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
      <h1>Products</h1>
    </div>
  </div>

  <section class="products-section" id="cookies">
    <div class="container">

      <h2 class="section-heading">Cookies</h2>
      <div class="flavor-grid">

        <article class="flavor-card" data-flavor="classic">
          <div class="flavor-photo"><img src="images/classic.png" alt="Classic chocolate chip cookie, three stacked"></div>
          <div class="flavor-info">
            <h3>Classic &mdash; &#8369;25</h3>
            <p>Our original and everyone's favorite. A soft, chewy cookie with crisp golden edges, loaded with melty chocolate chips in every bite. Simple, comforting, and perfect with a glass of milk.</p>
            <button type="button" class="flavor-back">&larr; Back to all cookies</button>
          </div>
        </article>

        <article class="flavor-card" data-flavor="cookies-cream">
          <div class="flavor-photo"><img src="images/cnc.png" alt="Cookies and cream cookie, three stacked"></div>
          <div class="flavor-info">
            <h3>Cookies n Cream &mdash; &#8369;28</h3>
            <p>A soft vanilla cookie base mixed with crushed chocolate sandwich cookies and topped with a square of white chocolate. Sweet, creamy, and crunchy all at once.</p>
            <button type="button" class="flavor-back">&larr; Back to all cookies</button>
          </div>
        </article>

        <article class="flavor-card" data-flavor="double-choco">
          <div class="flavor-photo"><img src="images/doublechoc.png" alt="Double chocolate cookie, three stacked"></div>
          <div class="flavor-info">
            <h3>Double Choco &mdash; &#8369;28</h3>
            <p>For serious chocolate lovers. A deep, rich chocolate cookie packed with big chocolate chunks that stay gooey when warm. Fudgy in the middle and chewy on the edges.</p>
            <button type="button" class="flavor-back">&larr; Back to all cookies</button>
          </div>
        </article>

        <article class="flavor-card" data-flavor="rocky-road">
          <div class="flavor-photo"><img src="images/rockyroad.png" alt="Rocky road cookie, three stacked"></div>
          <div class="flavor-info">
            <h3>Rocky Road &mdash; &#8369;30</h3>
            <p>A chocolate cookie loaded with soft marshmallows and crunchy nuts, inspired by the classic rocky road treat. Chewy, gooey, and crunchy in every bite.</p>
            <button type="button" class="flavor-back">&larr; Back to all cookies</button>
          </div>
        </article>

        <article class="flavor-card" data-flavor="smores">
          <div class="flavor-photo"><img src="images/smores.png" alt="S'mores cookie, three stacked"></div>
          <div class="flavor-info">
            <h3>S'Mores &mdash; &#8369;33</h3>
            <p>Inspired by the campfire favorite. A buttery cookie with gooey marshmallow, melted chocolate, and graham crumbs, topped with a chocolate square. Sweet, toasty, and extra indulgent.</p>
            <button type="button" class="flavor-back">&larr; Back to all cookies</button>
          </div>
        </article>

        <article class="flavor-card" data-flavor="red-velvet">
          <div class="flavor-photo"><img src="images/redvelvet.png" alt="Red velvet cookie, three stacked"></div>
          <div class="flavor-info">
            <h3>Red Velvet &mdash; &#8369;35</h3>
            <p>A soft, tender red velvet cookie with a hint of cocoa and a rich red color, studded with creamy white chocolate chips. Sweet and slightly tangy, like red velvet cake in cookie form.</p>
            <button type="button" class="flavor-back">&larr; Back to all cookies</button>
          </div>
        </article>

        <article class="flavor-card" data-flavor="biscoff">
          <div class="flavor-photo"><img src="images/biscoff.png" alt="Biscoff cookie, three stacked"></div>
          <div class="flavor-info">
            <h3>Biscoff &mdash; &#8369;37</h3>
            <p>Our fan-favorite treat. A soft cookie made with Biscoff spread and white chocolate chips, topped with a whole Biscoff cookie. Caramelized, spiced, and creamy with a satisfying crunch on top.</p>
            <button type="button" class="flavor-back">&larr; Back to all cookies</button>
          </div>
        </article>

      </div>

      <div class="combo-row">
        <div class="combo-box">
          <h3>Boxed sets</h3>
          <div class="combo-cols">
            <div>
              <strong>Box of 4:</strong>
              <ul>
                <li>Classic &mdash; &#8369;95</li>
                <li>Cookies n Cream &mdash; &#8369;105</li>
                <li>Double Choco &mdash; &#8369;105</li>
                <li>Rocky Road &mdash; &#8369;110</li>
                <li>S'Mores &mdash; &#8369;120</li>
                <li>Red Velvet &mdash; &#8369;125</li>
                <li>Biscoff &mdash; &#8369;135</li>
              </ul>
            </div>
            <div>
              <strong>Box of 6:</strong>
              <ul>
                <li>Classic &mdash; &#8369;140</li>
                <li>Cookies n Cream &mdash; &#8369;155</li>
                <li>Double Choco &mdash; &#8369;155</li>
                <li>Rocky Road &mdash; &#8369;165</li>
                <li>S'Mores &mdash; &#8369;180</li>
                <li>Red Velvet &mdash; &#8369;195</li>
                <li>Biscoff &mdash; &#8369;210</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="mix-match">
          <h3>Mix n Match!</h3>
          <div class="mix-match-options">
            <div>Box of 4 <span>&#8369;120</span>choose any 4 flavors</div>
            <div>Box of 6 <span>&#8369;180</span>choose any 6 flavors</div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <section class="products-section" id="baked-goods">
    <div class="container">
      <h2 class="section-heading">Brownies &amp; Banana Bread</h2>

      <div class="bake-grid">
        <article class="bake-card">
          <figure><img src="images/bananacake.png" alt="Banana bread loaf topped with sliced almonds and chocolate chips"></figure>
          <div class="bake-tag">
            <h3>Banana Bread &mdash; &#8369;160</h3>
            <p>Made with ripe bananas for a soft, moist, and flavorful treat, topped with sliced almonds and chocolate chips.</p>
          </div>
        </article>

        <article class="bake-card">
          <figure><img src="images/brownie.png" alt="Chocolate brownie in a foil pan"></figure>
          <div class="bake-tag">
            <h3>Brownies &mdash; &#8369;26 <small>(per piece)</small></h3>
            <p>Rich, chocolatey, soft and gooey on the inside, with a crust on the outside.</p>
          </div>
        </article>

        <article class="bake-card">
          <figure><img src="images/brownuts.png" alt="Chocolate brownie topped with almonds and chocolate chunks"></figure>
          <div class="bake-tag">
            <h3>Brownies w/ Nuts &mdash; &#8369;28 <small>(per piece)</small></h3>
            <p>A delicious chocolate brownie with added nuts for extra texture and flavor.</p>
          </div>
        </article>
      </div>

      <div style="padding-bottom: 40px;">
        <a href="order.php" class="btn btn-solid">Order Now</a>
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