<?php
include "db.php";

/* ================= DELETE ================= */
if (isset($_GET['delete'])) {
    mysqli_query($conn, "DELETE FROM products WHERE id=".(int)$_GET['delete']);
    header("Location: products_crud.php");
    exit;
}

/* ================= EDIT ================= */
$edit = false;
$data = [];

if (isset($_GET['edit'])) {
    $edit = true;
    $id = (int)$_GET['edit'];
    $data = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM products WHERE id=$id")
    );
}

/* ================= CATEGORY ================= */
$selected_category = $_POST['category_id'] ?? ($data['category_id'] ?? '');

/* ================= SAVE ================= */
if (isset($_POST['save'])) {

    $category_id     = $_POST['category_id'];
    $sub_category_id = $_POST['sub_category_id'];
    $product_name    = $_POST['product_name'];
    $price           = $_POST['price'];
    $quantity        = $_POST['quantity'];

    if (!empty($_FILES['image']['name'])) {
        $image = time()."_".$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$image");
    } else {
        $image = $_POST['old_image'] ?? '';
    }

    if (!empty($_POST['id'])) {
        mysqli_query($conn, "UPDATE products SET
            category_id='$category_id',
            sub_category_id='$sub_category_id',
            product_name='$product_name',
            price='$price',
            quantity='$quantity',
            image='$image'
            WHERE id=".$_POST['id']
        );
    } else {
        mysqli_query($conn, "INSERT INTO products
        (category_id, sub_category_id, product_name, price, quantity, image)
        VALUES
        ('$category_id','$sub_category_id','$product_name','$price','$quantity','$image')");
    }

    header("Location: products_crud.php");
    exit;
}

/* ================= DROPDOWNS ================= */
$categories = mysqli_query($conn, "SELECT * FROM categories");

$sub_categories = $selected_category
    ? mysqli_query($conn, "SELECT * FROM sub_categories WHERE category_id='$selected_category'")
    : [];

/* ================= PRODUCT LIST ================= */
$products = mysqli_query($conn, "
SELECT 
    p.*, 
    c.name AS category_name, 
    s.name AS sub_category_name
FROM products p
JOIN categories c ON p.category_id = c.id
JOIN sub_categories s ON p.sub_category_id = s.id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products CRUD</title>
    <link rel="stylesheet" href="css/product.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="content">

<h2><?= $edit ? "Edit Product" : "Add Product" ?></h2>

<form method="post" enctype="multipart/form-data">

<?php if ($edit): ?>
    <input type="hidden" name="id" value="<?= $data['id'] ?>">
    <input type="hidden" name="old_image" value="<?= $data['image'] ?>">
<?php endif; ?>

<select name="category_id" onchange="this.form.submit()" required>
    <option value="">Select Category</option>
    <?php while ($cat = mysqli_fetch_assoc($categories)) { ?>
        <option value="<?= $cat['id'] ?>" <?= ($selected_category == $cat['id']) ? "selected" : "" ?>>
            <?= $cat['name'] ?>
        </option>
    <?php } ?>
</select>

<select name="sub_category_id" required>
    <option value="">Select Sub Category</option>
    <?php if ($sub_categories) while ($sub = mysqli_fetch_assoc($sub_categories)) { ?>
        <option value="<?= $sub['id'] ?>" <?= (($data['sub_category_id'] ?? '') == $sub['id']) ? "selected" : "" ?>>
            <?= $sub['name'] ?>
        </option>
    <?php } ?>
</select>

<input type="text" name="product_name" placeholder="Product Name"
       value="<?= $data['product_name'] ?? '' ?>" required>

<input type="number" name="price" placeholder="Price"
       value="<?= $data['price'] ?? '' ?>" required>

<input type="number" name="quantity"
       value="<?= $data['quantity'] ?? 1 ?>" required>

<input type="file" name="image">

<?php if (!empty($data['image'])): ?>
    <img src="uploads/<?= $data['image'] ?>" width="70">
<?php endif; ?>

<button name="save"><?= $edit ? "Update Product" : "Add Product" ?></button>

<?php if ($edit): ?>
    <a href="products_crud.php">Cancel</a>
<?php endif; ?>

</form>

<hr>

<h2>Product List</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Category</th>
    <th>Sub Category</th>
    <th>Product</th>
    <th>Price</th>
    <th>Qty</th>
    <th>Action</th>
</tr>

<?php while ($p = mysqli_fetch_assoc($products)) { ?>
<tr>
    <td><?= $p['category_name'] ?></td>
    <td><?= $p['sub_category_name'] ?></td>
    <td><?= $p['product_name'] ?></td>
    <td><?= $p['price'] ?></td>
    <td><?= $p['quantity'] ?></td>
    <td>
        <a href="?edit=<?= $p['id'] ?>">Edit</a> |
        <a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>
