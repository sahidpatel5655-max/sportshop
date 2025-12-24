<?php    
include "navbar.php";
include "db.php";

/* ADD CATEGORY */
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    mysqli_query($conn, "INSERT INTO categories (name) VALUES ('$name')");
    header("Location: categories.php");
    exit;
}

/* DELETE CATEGORY */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM categories WHERE id=$id");
    header("Location: categories.php");
    exit;
}

/* FETCH FOR EDIT */
$edit_id = "";
$edit_name = "";

if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM categories WHERE id=$edit_id"));
    if ($edit) $edit_name = $edit['name'];
}

/* UPDATE CATEGORY */
if (isset($_POST['update'])) {
    $id   = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    mysqli_query($conn, "UPDATE categories SET name='$name' WHERE id=$id");
    header("Location: categories.php");
    exit;
}

/* FETCH ALL */
$data = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Category Management</title>
    <link rel="stylesheet" href="css/categories.css">
</head>

<body>

<h2>Category Management</h2>

<!-- ADD / UPDATE FORM -->
<form method="post" class="category-form">
    <input type="text" name="name"
           placeholder="Category Name"
           value="<?= htmlspecialchars($edit_name) ?>" required>

    <?php if ($edit_id == "") { ?>
        <button name="add">Add Category</button>
    <?php } else { ?>
        <input type="hidden" name="id" value="<?= $edit_id ?>">
        <button name="update">Update Category</button>
        <a href="categories.php">Cancel</a>
    <?php } ?>
</form>

<a href="sub_categories.php" class="manage-sub">➕ Manage Sub Categories</a>

<!-- TABLE -->
<table class="category-table">
    <tr>
        <th>Category</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td>
            <a href="categories.php?edit=<?= $row['id'] ?>">Edit</a> |
            <a href="categories.php?delete=<?= $row['id'] ?>"
               class="delete"
               onclick="return confirm('Delete this category?')">
               Delete
            </a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
