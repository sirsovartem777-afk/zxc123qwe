
<?php
session_start();
include "bdconnect.php";
include "validate_user.php";

// Проверяем, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Проверка на админа (если id_user = 1)
if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == 1) {
    header("Location: profile_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет</title>
</head>
<body>
<?php 
if ($user) {
    echo "<h2>Вы вошли под именем, " . htmlspecialchars($user["name"]) . "!</h2>";
} else {
    echo "<h2>Ошибка: пользователь не найден</h2>";
}
?>
<p>Фото</p>
<img src="image/123.png" alt="Фото пользователя" style="max-width: 150px; border-radius: 10px;">
<p>Возраст</p> 19
<p>Зарплата</p>
999999$
<a href="my_orders.php">Мои заказы</a><br>
<a href="logout.php">Выйти из аккаунта</a><br>
<a href="index.php">На главную</a>
</body>
</html>