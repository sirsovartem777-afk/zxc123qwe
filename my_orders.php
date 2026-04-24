<?php
include "bdconnect.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user_id'];

// Удаление заказа (только для админа id=9)
if ($id_user == 9 && isset($_GET['delete_order'])) {
    $order_id = (int)$_GET['delete_order'];
    mysqli_query($link, "DELETE FROM orders WHERE id_order = $order_id");
    header("Location: my_orders.php");
    exit;
}

// Если админ (id_user = 9) - показываем ВСЕ заказы всех пользователей
if ($id_user == 9) {
    $sql = "SELECT o.*, t.name as tovar_name, t.cena as tovar_price, u.name as user_name 
            FROM orders o 
            JOIN tovars t ON o.id_tovar = t.id 
            JOIN users u ON o.id_user = u.id_user 
            ORDER BY o.id_order DESC, o.datatime DESC";
} else {
    // Обычный пользователь - только свои заказы
    $sql = "SELECT o.*, t.name as tovar_name, t.cena as tovar_price 
            FROM orders o 
            JOIN tovars t ON o.id_tovar = t.id 
            WHERE o.id_user = $id_user 
            ORDER BY o.id_order DESC, o.datatime DESC";
}

$result = mysqli_query($link, $sql);

// Группируем заказы по id_order
$orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    $order_id = $row['id_order'];
    if (!isset($orders[$order_id])) {
        $orders[$order_id] = [
            'id_order' => $order_id,
            'id_user' => $row['id_user'],
            'user_name' => isset($row['user_name']) ? $row['user_name'] : '',
            'datatime' => $row['datatime'],
            'status' => $row['status'],
            'total_cost' => 0,
            'items' => []
        ];
    }
    $orders[$order_id]['total_cost'] += $row['cost'];
    $orders[$order_id]['items'][] = [
        'name' => $row['tovar_name'],
        'quantity' => $row['quantity'],
        'price' => $row['tovar_price'],
        'cost' => $row['cost']
    ];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои заказы</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .order {
            border: 1px solid #ddd;
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 5px;
        }
        .order-header {
            background: #4CAF50;
            color: white;
            padding: 10px;
            margin: -15px -15px 15px -15px;
            border-radius: 5px 5px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f2f2f2; }
        .total { font-weight: bold; font-size: 18px; margin-top: 10px; text-align: right; }
        .btn { display: inline-block; padding: 8px 15px; background: #4CAF50; color: white; text-decoration: none; margin: 5px; }
        .btn-back { background: #666; }
        .btn-delete { background: #f44336; }
        .btn-delete:hover { background: #da190b; }
        .admin-badge { background: #ff9800; padding: 3px 8px; border-radius: 3px; font-size: 12px; margin-left: 10px; }
        .status {
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-new { background: #ffc107; color: #000; }
        .status-confirmed { background: #4CAF50; color: #fff; }
        .status-cancelled { background: #f44336; color: #fff; }
        .order-actions { margin-top: 10px; text-align: right; }
    </style>
</head>
<body>
    <h1>
        Мои заказы
        <?php if ($id_user == 9): ?>
            <span class="admin-badge">Режим администратора (все заказы)</span>
        <?php endif; ?>
    </h1>
    
    <?php if (empty($orders)): ?>
        <p>Заказов не найдено</p>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <div class="order">
                <div class="order-header">
                    <div>
                        <strong>Заказ #<?= $order['id_order'] ?></strong> 
                        от <?= date('d.m.Y H:i', strtotime($order['datatime'])) ?>
                        <?php if ($id_user == 9 && isset($order['user_name'])): ?>
                            - Пользователь: <strong><?= htmlspecialchars($order['user_name']) ?></strong>
                        <?php endif; ?>
                    </div>
                    <div>
                        <span class="status status-<?= strtolower($order['status']) == 'новый' ? 'new' : (strtolower($order['status']) == 'подтвержден' ? 'confirmed' : 'cancelled') ?>">
                            <?= $order['status'] ?>
                        </span>
                    </div>
                </div>
                
                <table>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Сумма</th>
                    </tr>
                    <?php foreach ($order['items'] as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= number_format($item['price'], 2) ?> ₽</td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($item['cost'], 2) ?> ₽</td>
                    </tr>
                    <?php endforeach; ?>
                </table>
                
                <div class="total">
                    Итого: <?= number_format($order['total_cost'], 2) ?> ₽
                </div>
                
                <?php if ($id_user == 9): ?>
                    <div class="order-actions">
                        <a href="my_orders.php?delete_order=<?= $order['id_order'] ?>" 
                           class="btn btn-delete" 
                           onclick="return confirm('Удалить заказ #<?= $order['id_order'] ?>?')">Удалить заказ</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <br>
    <a href="profile.php" class="btn btn-back">Назад в профиль</a>
    <a href="index.php" class="btn btn-back">На главную</a>
</body>
</html>