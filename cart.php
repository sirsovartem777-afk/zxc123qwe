<?php
include "bdconnect.php";
session_start();

$message = "";
$message_type = "";

// Оформление заказа
if (isset($_POST['checkout'])) {
    if (!isset($_SESSION['user_id'])) {
        $message = "Ошибка: необходимо авторизоваться";
        $message_type = "error";
    } elseif (empty($_SESSION['cart'])) {
        $message = "Ошибка: корзина пуста";
        $message_type = "error";
    } else {
        $id_user = $_SESSION['user_id'];
        $datatime = date('Y-m-d H:i:s');
        $id_order = time();
        
        $success = true;
        
        foreach ($_SESSION['cart'] as $tovar_id => $quantity) {
            $price_query = mysqli_query($link, "SELECT cena FROM tovars WHERE id = $tovar_id");
            $price_row = mysqli_fetch_assoc($price_query);
            $cost = $price_row['cena'] * $quantity;
            
            // Добавляем статус "Новый"
            $sql = "INSERT INTO orders (id_order, id_user, id_tovar, quantity, cost, datatime, status) 
                    VALUES ($id_order, $id_user, $tovar_id, $quantity, $cost, '$datatime', 'Новый')";
            
            if (!mysqli_query($link, $sql)) {
                $success = false;
                $message = "Ошибка при оформлении: " . mysqli_error($link);
                $message_type = "error";
                break;
            }
        }
        
        if ($success) {
            $_SESSION['cart'] = [];
            $message = "Заказ успешно оформлен! Номер заказа: " . $id_order;
            $message_type = "success";
        }
    }
}

// Получаем товары из сессии для отображения
$cart_items = [];
$total_sum = 0;

if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $ids_str = implode(',', array_map('intval', $ids));
    
    $query = "SELECT tovars.id, tovars.name, categories.category, tovars.cena 
              FROM tovars, categories 
              WHERE tovars.id_cat = categories.id_cat 
              AND tovars.id IN ($ids_str)";
    $result = mysqli_query($link, $query);
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['quantity'] = $_SESSION['cart'][$row['id']];
            $row['subtotal'] = $row['cena'] * $row['quantity'];
            $total_sum += $row['subtotal'];
            $cart_items[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        td, th { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #4CAF50; color: white; }
        .cart-summary { font-size: 20px; font-weight: bold; margin: 20px 0; }
        button, .btn {
            background: #4CAF50; color: white; border: none;
            padding: 8px 15px; cursor: pointer; text-decoration: none;
            display: inline-block; margin: 5px;
        }
        .remove-btn { background: #f44336; }
        .checkout-btn { background: #2196F3; font-size: 18px; padding: 10px 20px; }
        button:hover { background: #45a049; }
        .remove-btn:hover { background: #da190b; }
        .checkout-btn:hover { background: #0b7dda; }
        .quantity-input { width: 60px; text-align: center; }
        a { color: white; text-decoration: none; }
        .message { padding: 10px; margin: 10px 0; border-radius: 5px; }
        .message.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .message.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <h1>Корзина</h1>
    
    <?php if ($message): ?>
        <div class="message <?= $message_type ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>
    
    <?php if (empty($cart_items)): ?>
        <p>Корзина пуста</p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Категория</th>
                <th>Цена</th>
                <th>Кол-во</th>
                <th>Сумма</th>
                <th>Действие</th>
            </tr>
            <?php foreach ($cart_items as $item): ?>
            <tr>
                <td><?= $item['id'] ?></td>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= htmlspecialchars($item['category']) ?></td>
                <td><?= number_format($item['cena'], 2) ?> ₽</td>
                <td>
                    <form action="update_cart.php" method="POST" style="display: inline;">
                        <input type="hidden" name="tovar_id" value="<?= $item['id'] ?>">
                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="0" class="quantity-input">
                        <button type="submit">Обновить</button>
                    </form>
                </td>
                <td><?= number_format($item['subtotal'], 2) ?> ₽</td>
                <td>
                    <a href="remove_from_cart.php?id=<?= $item['id'] ?>" class="btn remove-btn" onclick="return confirm('Удалить товар?')">Удалить</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        
        <div class="cart-summary">
            <p>Всего товаров: <strong><?= count($cart_items) ?></strong></p>
            <p>Общая сумма: <strong><?= number_format($total_sum, 2) ?> ₽</strong></p>
        </div>
        
        <form method="POST" style="display: inline;">
            <button type="submit" name="checkout" class="btn checkout-btn">✅ Оформить заказ</button>
        </form>
        <a href="clear_cart.php" class="btn remove-btn" onclick="return confirm('Очистить корзину?')">Очистить корзину</a>
    <?php endif; ?>
    
    <br><br>
    <a href="table_tovars.php" class="btn">Продолжить покупки</a>
    <a href="index.php" class="btn">На главную</a>
</body>
</html>