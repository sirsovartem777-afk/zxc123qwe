<?php
session_start();

if (isset($_POST['tovar_id'], $_POST['quantity'])) {
    $tovar_id = (int)$_POST['tovar_id'];
    $quantity = (int)$_POST['quantity'];
    
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$tovar_id]);
    } else {
        $_SESSION['cart'][$tovar_id] = $quantity;
    }
}

header("Location: cart.php");
exit;
?>