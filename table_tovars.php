<?
    include "func.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    h3 {
        font-size: 50px;
        font-family: arial;
        margin: 50px 0 20px;
    }

    table {
        border-collapse: collapse;
        width: 900px;
        margin: 0 auto;
    }

    tr:first-of-type td {
        font-weight: 700;
        font-size: 20px;
    }

    td {
        font-family: arial;
        font-size: 20px;
        text-align: center;
        background: #d9ffd4;
        padding: 10px 0;
        border: 2px #000 solid;
    }

    a {
        font-family: arial;
        font-weight: 600;
        text-decoration: none;
        color: #000;
        display: flex;
        width: max-content;
        background: #eee;
        padding: 10px 20px;
        border: 2px #adabab solid;
        border-radius: 100px;
        margin: 20px auto 0;
        transition: all .2s ease-in-out;
    }

    a:hover {
        color: #fff;
        background: #adabab;
    }

    .filter {
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 250px;
        margin: 20px auto;
        padding: 15px;
        border: 1px solid #ccc;
        background-color: #f9f9f9;
    }

    .filter label {
        display: inline-block;
        margin-right: 10px;
        font-family: Arial, sans-serif;
        font-size: 14px;
        color: #333;
    }

    .filter select {
        width: 100%;
        padding: 5px;
        margin-right: 10px;
        border: 1px solid #999;
        background-color: #fff;
        font-family: Arial, sans-serif;
        font-size: 14px;
        color: #000;
    }

    .filter input[type="submit"] {
        padding: 5px 15px;
        border: 1px solid #666;
        background-color: #e0e0e0;
        font-family: Arial, sans-serif;
        font-size: 14px;
        color: #000;
        cursor: pointer;
    }

    .filter input[type="submit"]:hover,
    .filter input[type="submit"]:active {
        background-color: #d0d0d0;
    }
</style>
</head>
<body>
<h3 align="center">Список товаров</h3>
<form action="" method="post" class="filter">
    <label for="category">Выбор по категории </label>
    <select name="category" id="category">
        <option value="Все">Все</option>
        <?php
            echo show_categories();
        ?>
    </select>
    <input type="submit" value="Фильтр" name="filter">
    <select name="cena">
        <option value="0">Без сортировки</option>
        <option value="min">По убыванию цены</option>
        <option value="max">По возрастанию цены</option>
    </select>
    <input type="submit" value="Сортировка" name="sort">
</form>
<br>
<table width="100%" border="2">
    <tr><td>Номер</td><td>Наименование</td><td>Категория</td><td>Цена</td><td>Количество</td><td>Срок годности</td><td>Подробнее</td><td>Добавить в корзину</td></tr>
    <?
    if (isset($_POST["filter"]) OR isset($_POST["sort"]) OR isset($_POST["search"])) {
        echo show_tovars();
    } else {
        echo show_tovars(true);
    }
    ?>
</table>
<br>
<a href="index.php">На главную</a>
</body>
</html>