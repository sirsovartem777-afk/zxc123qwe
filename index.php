<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Склад товаров</title>
</head>
<body>
<h1>Список товаров</h1>
<?
    include "tovars.php";
?>
    <br>
    <a href="vvod_tovars.php">Добавить товар</a><br>
    <a href="ud_tovars.php">Удалить товар</a><br>
    <a href="table_tovars.php">Посмотреть в виде таблицы</a><br>
    <a href="card_tovars.php">Посмотреть в виде карточек</a><br>
    <a href="cart.php">Корзина</a><br><br>
    <a href="vvod_categories.php">Добавить категорию</a><br>
    <?
    session_start();
    if (isset($_SESSION['user_id'])) {
        echo '<a href="profile.php">Личный кабинет</a><br>';
        echo '<a href="logout.php">Выход</a><br>';
    } else {
        echo '<a href="registr.php">Регистрация</a><br>';
        echo '<a href="login.php">Вход</a><br>';
    }
    ?>
</body>
</html>