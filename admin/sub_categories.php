<?php
include "db.php";

/* ================= ADD SUB CATEGORY ================= */
if (isset($_POST['add'])) {
    $cat_id = (int)$_POST['category_id'];
    $name   = mysqli_real_escape_string($conn, $_POST['name']);

    mysqli_query($conn,
        "INSERT INTO sub_categories (category_id, name)
         VALUES ($cat_id, '$name')"
    );

    header("Location: sub_categories.php");
    exit;
}

/* ================= DELETE ================= */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM sub_categories WHERE id=$id");
    header("Location: sub_categories.php");
    exit;
}

/* ================= FETCH FOR EDIT ================= */
$edit_id = "";
$edit_name = "";
$edit_cat = "";

if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM sub_categories WHERE id=$edit_id")
    );

    if ($edit) {
        $edit_name = $edit['name'];
        $edit_cat  = $edit['category_id'];
    }
}

/* ================= UPDATE ================= */
if (isset($_POST['update'])) {
    $id     = (int)$_POST['id'];
    $cat_id = (int)$_POST['category_id'];
    $name   = mysqli_real_escape_string($conn, $_POST['name']);

    mysqli_query($conn,
        "UPDATE sub_categories
         SET category_id=$cat_id, name='$name'
         WHERE id=$id"
    );

    header("Location: sub_categories.php");
    exit;
}

/* ================= FETCH DATA ================= */
$categories = mysqli_query($conn, "SELECT * FROM categories");
$data = mysqli_query($conn,
    "SELECT sub_categories.*, categories.name AS category
     FROM sub_categories
     JOIN categories ON sub_categories.category_id = categories.id
     ORDER BY sub_categories.id DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sub Categories</title>
    <link rel="stylesheet" href="css/sub_categories.css">
</head>

<body>
<?php include 'navbar.php' ?>
<h2>Sub Category Management</h2>

<!-- ADD / UPDATE FORM -->
<form method="post">
    <select name="category_id" required>
        <option value="">Select Category</option>
        <?php
        mysqli_data_seek($categories, 0);
        while ($cat = mysqli_fetch_assoc($categories)) {
            $selected = ($cat['id'] == $edit_cat) ? "selected" : "";
            echo "<option value='{$cat['id']}' $selected>{$cat['name']}</option>";
        }
        ?>
    </select>

    <input type="text" name="name"
           placeholder="Sub Category Name"
           value="<?= htmlspecialchars($edit_name) ?>"
           required>

    <?php if ($edit_id == "") { ?>
        <button name="add">Add</button>
    <?php } else { ?>
        <input type="hidden" name="id" value="<?= $edit_id ?>">
        <button name="update">Update</button>
        <a href="sub_categories.php">Cancel</a>
    <?php } ?>
</form>

<!-- VIEW TABLE -->
<table>
    <tr>
        <th>Category</th>
        <th>Sub Category</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= htmlspecialchars($row['category']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td>
            <a href="sub_categories.php?edit=<?= $row['id'] ?>">Edit</a> |
            <a href="sub_categories.php?delete=<?= $row['id'] ?>"
               onclick="return confirm('Delete this sub category?')">
               Delete
            </a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
