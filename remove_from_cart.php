<?php
session_start();

if (isset($_GET['id'])) {
    $tovar_id = (int)$_GET['id'];
    unset($_SESSION['cart'][$tovar_id]);
}

header("Location: cart.php");
exit;
?>