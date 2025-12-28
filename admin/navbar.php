<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>

<link rel="stylesheet" type="text/css" href="css/navbar.css?v=<?php echo time(); ?>">

<div class="navbar">
    <div class="logo">SPORTS ZONE</div>

    <div class="menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="categories.php">Categories</a>
        <a href="products_crud.php">Products</a>
        <a href="orders.php">Orders</a>
         <a href="orders.php">Payment</a>
          <a href="orders.php">User</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>
