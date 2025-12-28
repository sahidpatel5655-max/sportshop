<?php
session_start();

$admin_user = "admin";
$admin_pass = "admin123";

if (isset($_POST['login'])) {

    if ($_POST['username'] == $admin_user && $_POST['password'] == $admin_pass) {

        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
        exit;

    } else {
        echo "<script>alert('Wrong Username or Password');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
<link rel="stylesheet" type="text/css" href="css/login.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="login-box">
    <h2>Admin Login</h2>
    
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>
</div>

</body>
</html>
