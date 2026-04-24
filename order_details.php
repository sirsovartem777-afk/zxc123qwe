
<?php
include "bdconnect.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user_id'];
$id_order = isset($_GET['id_order']) ? (int)$_GET['id_order'] : 0;

// Получаем товары в заказе
$sql = "SELECT o.*, t.name 
        FROM orders o 
        JOIN tovars t ON o.id_tovar = t.id 
        WHERE o.id_order = $id_order AND o.id_user = $id_user";
$result = mysqli_query($link, $sql);

$total = 0;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Детали заказа #<?= $id_order ?></title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 10px; border: 1px solid #ddd; }
        th { background: #4CAF50; color: white; }
        .btn { display: inline-block; padding: 8px 15px; background: #4CAF50; color: white; text-decoration: none; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Детали заказа #<?= $id_order ?></h1>
    
    <?php if (mysqli_num_rows($result) == 0): ?>
        <p>Заказ не найден</p>
    <?php else: ?>
        <table>
            <tr><th>Товар</th><th>Кол-во</th><th>Цена за шт.</th><th>Сумма</th></tr>
            <?php while ($row = mysqli_fetch_assoc($result)): 
                $total += $row['cost'];
            ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= number_format($row['cost'] / $row['quantity'], 2) ?> ₽</td>
                <td><?= number_format($row['cost'], 2) ?> ₽</td>
            </tr>
            <?php endwhile; ?>
            <tr style="font-weight: bold; background: #f9f9f9;">
                <td colspan="3">Итого:</td>
                <td><?= number_format($total, 2) ?> ₽</td>
            </tr>
        </table>
    <?php endif; ?>
    
    <br>
    <a href="my_orders.php" class="btn">← К списку заказов</a>
</body>
</html>