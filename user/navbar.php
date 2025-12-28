<?php
// Example cart count
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
$isLoggedIn = isset($_SESSION['user']);
?>
<link rel="stylesheet" type="text/css" href="css/navbar.css">

<nav class="navbar">
  <div class="logo"> 🏏 SPORTS ZONE</div>

  <ul class="nav-links" id="navLinks">
    <li><a href="index.php">HOME</a></li>
    <li><a href="products.php">PRODUCT</a></li>
    <li><a href="index.php">❤️ My Wishlist</a></li>
  </ul>

  <div class="nav-icons">
    <form action="search.php" method="GET" class="search-box">
      <input type="text" name="q" placeholder="Search products..." required>
      <button type="submit">🔍</button>
    </form>

    <a href="cart.php" class="cart">
      🛒 <span class="cart-count"><?= $cartCount ?></span>
    </a>

    <?php if ($isLoggedIn): ?>
      <a href="profile.php">👤 <?= $_SESSION['user'] ?></a>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="registration.php">Register</a>
    <?php endif; ?>

    <span class="menu-icon" onclick="toggleMenu()">☰</span>
  </div>
</nav>
