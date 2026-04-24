<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    h2 {
        font-size: 50px;
        font-family: arial;
        margin: 50px 0 20px;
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

    .tovars {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .tovar {
        width: calc(33.33% - 13.33px);
        background: #eee;
        padding: 10px 20px;
        box-sizing: border-box;
        border: 2px #adabab solid;
    }

    .tovar__name {
        font-family: arial;
        font-size: 20px;
        text-transform: uppercase;
        text-align: center;
        color: #000;
        margin: 0 0 10px;
    }

    .tovar ul {
        list-style: none;
        padding-left: 0;
        margin: 0;
    }

    .tovar ul li {
        font-family: arial;
        font-size: 15px;
        display: flex;
        justify-content: space-between;
        line-height: 30px;
        border-bottom: 1px #000 solid;
        padding: 0 5px;
    }

    .tovar ul li:first-of-type {
        border-top: 1px #000 solid;
    }

    .tovar ul li span {
        
        font-size: 14px;
    }
</style>
</head>
<body>
<h2 align="center">Список товаров</h2>
<div class="tovars">
<?
    include "bdconnect.php";
    
    $result = mysqli_query($link, "SELECT * FROM `tovars`, `categories` WHERE tovars.id_cat = categories.id_cat");

    while ($row = mysqli_fetch_array($result))
    {?>
    <div class="tovar">
        <h3 class="tovar__name"><?=$row['name']?></h3>
        <ul>
            <li><span>Цена: </span><?=$row['cena']?></li>
            <li><span>Количество: </span><?=$row['kol']?></li>
            <li><span>Срок годности: </span><?=$row['srok']?></li>
            <li><span>Категория: </span><?=$row['category']?></li>
        </ul>
        <a href="tovar.php?id=<?=$row['id']?>">Подробнее</a>
    </div>
    <?}
    ?>
</div>

<a href="index.php">На главную</a>
</body>
</html>