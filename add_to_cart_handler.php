<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['tovar_id'])) {
    $tovar_id = (int)$_POST['tovar_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    if (isset($_SESSION['cart'][$tovar_id])) {
        $_SESSION['cart'][$tovar_id] += $quantity;
    } else {
        $_SESSION['cart'][$tovar_id] = $quantity;
    }
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
?>