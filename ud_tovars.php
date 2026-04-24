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

        a, input[type="submit"] {
            font-family: arial;
            font-weight: 600;
            text-decoration: none;
            font-size: 16px;
            color: #000;
            display: flex;
            justify-content: center;
            width: 138px;
            background: #eee;
            box-sizing: border-box;
            padding: 10px 20px;
            border: 2px #adabab solid;
            border-radius: 100px;
            transition: all .2s ease-in-out;
        }

        a:hover, input[type="submit"]:hover {
            color: #fff;
            background: #adabab;
        }

        .btns {
            display: flex;
            justify-content: center;
            gap: 20px;
        }
    </style>
</head>
<body>
<?php
include "bdconnect.php";

if ($_POST["ud_id"])
{
    $mass = $_POST["ud_id"];
    $i=0;
    while ($mass[$i])
    {
        $sql = "DELETE FROM tovars WHERE id=$mass[$i]";
        $result1 = mysqli_query($link, $sql) or die("Query failed");
        $i++;
    }
    Header("Location: uspex.php?i=2");
}
?>
<h3 align="center">Список товаров</h3>
<form method="post" action="ud_tovars.php">
    <table width="100%" border="2">
        <tr>
            <td>Номер</td>
            <td>Наименование</td>
            <td>Цена</td>
            <td>Количество</td>
            <td>Срок</td>
            <td>Категория товара</td>
            <td>Редактировать</td>
            <td>Удалить</td>
        </tr>
        <?
        $result = mysqli_query($link, "SELECT * FROM `tovars`, `categories` WHERE tovars.id_cat = categories.id_cat");
        while ($row = mysqli_fetch_array($result))
        {
            $id = $row[0];
            echo "<tr>
                    <td>".$row["id"]."</td>
                    <td>".$row["name"]."</td>
                    <td>".$row["cena"]."</td>
                    <td>".$row["kol"]."</td>
                    <td>".$row["srok"]."</td>
                    <td>".$row["category"]."</td>
                    <td>";
        
        ?>
        <a href="update.php?id=<?=$id?>">Редактировать</a></td><td>
        <input type="checkbox" name="ud_id[]" value="<?=$id?>">
            <?echo "</td>
            </tr>";
        }?>
    </table>
    <br>

    <div class="btns">
        <input type="submit" name="ud" value="Удалить">
        <a href="index.php">На главную</a>
    </div>
</form>
</body>
</html>