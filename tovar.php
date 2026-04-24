<?
include "bdconnect.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM tovars, categories WHERE tovars.id_cat = categories.id_cat AND tovars.id = $id";
    $result = mysqli_query($link, $sql) or die ("товар не найден");

    $row = mysqli_fetch_array($result);
}
?>
<style>
    .tovar {
        font-family: Arial;
        display: flex;
        flex-direction: column;
        align-items: center;
        background-color: #eeeeee;
        border: #010101 3px solid;
        border-radius: 50px;
        padding: 75px 100px 200px;
        margin: 100px auto;
        width: 500px;
    }

    .tovar h1 {
        font-size: 80px;
        text-transform: uppercase;
        color: #010101;
        margin: 0;
    }

    .tovar h2 {
        font-weight: 400;
        font-size: 20px;
        margin: 0;
        color: orange;
        padding: 0 20px;
        border-bottom: orange 1px solid;
        margin-bottom: 200px;
    }

    .tovar__price {
        font-weight: 600;
        font-size: 50px;
        color: green;
    }

    .tovar__text {
        font-size: 30px;
        color: #010101;
    }

    .tovar ul {
        list-style: none;
        margin: 0;
        padding-left: 0;
    }

    .tovar ul li {
        font-size: 25px;
        color: #010101;
        padding: 10px 20px;
        border-bottom: #010101 1px solid;
    }

    .tovar ul li:first-of-type {
        border-top: #010101 1px solid;
    }

    .buttons {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-bottom: 200px;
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
        transition: all .2s ease-in-out;
    }

    a:hover {
        color: #fff;
        background: #adabab;
    }
</style>
<div class="tovar">
    <h1><?=$row['name']?></h1>
    <h2><?=$row['category']?></h2>
    <p class="tovar__price"><?=$row['cena']?> руб.</p>
    <p class="tovar__text">Доп. инфа:</p>
    <ul>
        <li>Годен до: <?=$row['srok']?></li>
        <li><?=$row['kol']?> шт.</li>
    </ul>
</div>
<div class="buttons">
<a href="card_tovars.php">Вернуться к катологу</a>
<a href="index.php">На главную</a>
</div>