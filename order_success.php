<?php
include "func.php";

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_order = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order_items = get_order_details($id_order, $_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заказ оформлен</title>
    <style>
        body { font-family: Arial; padding: 20px; text-align: center; }
        .success { color: green; font-size: 24px; }
        .btn { display: inline-block; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; margin-top: 20px; }
    </style>
</head>
<body>
    <h1 class="success">✅ Заказ успешно оформлен!</h1>
    <p>Номер заказа: <strong>#<?= $id_order ?></strong></p>
    
    <a href="my_orders.php" class="btn">Мои заказы</a>
    <a href="table_tovars.php" class="btn">Продолжить покупки</a>
</body>
</html>