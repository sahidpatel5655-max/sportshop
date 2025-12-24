<?php
$conn = mysqli_connect("localhost", "root", "", "sportshop");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
