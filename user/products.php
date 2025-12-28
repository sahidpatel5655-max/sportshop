<?php
session_start();
require_once __DIR__ . "/../admin/db.php";

/* ================= FETCH ACTIVE PRODUCTS ================= */
$products = mysqli_query($conn, "
    SELECT 
        p.*, 
        c.name AS category_name, 
        s.name AS sub_category_name
    FROM products p
    JOIN categories c ON p.category_id = c.id
    JOIN sub_categories s ON p.sub_category_id = s.id
    WHERE p.quantity > 0
    ORDER BY p.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sport Products</title>
    <link rel="stylesheet" href="css/products.css?v=<?= time(); ?>">
</head>

<body>

<?php include "navbar.php"; ?>

<div class="content">

<h2 class="page-title">PRODUCTS</h2>

<div class="product-grid">

<?php
if (mysqli_num_rows($products) > 0) {
    while ($p = mysqli_fetch_assoc($products)) {

        // IMAGE FIX
        $image = (!empty($p['image']) && file_exists(__DIR__ . "/../admin/uploads/" . $p['image']))
            ? $p['image']
            : "default.png";
?>
    <div class="product-box">

        <!-- PRODUCT IMAGE -->
        <img src="../admin/uploads/<?= htmlspecialchars($image) ?>" alt="Product Image">

        <!-- PRODUCT DETAILS -->
        <h3><?= htmlspecialchars($p['product_name']) ?></h3>

        <p class="category">
            <?= htmlspecialchars($p['category_name']) ?> /
            <?= htmlspecialchars($p['sub_category_name']) ?>
        </p>

        <p class="price">₹<?= htmlspecialchars($p['price']) ?></p>

        <?php if ($p['quantity'] > 0) { ?>
            <a href="cart_add.php?id=<?= $p['id'] ?>" class="btn">
                ADD TO CART 
            </a>
            <a href="cart_add.php?id=<?= $p['id'] ?>" class="btn">
                ❤️    
            </a>
        <?php } else { ?>
            <span class="out">Out of Stock</span>
        <?php } ?>

    </div>
<?php
    }
} else {
    echo "<p class='empty'>No products available</p>";
}
?>

</div>
</div>

</body>
</html>
