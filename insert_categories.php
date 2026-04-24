<?php
include "bdconnect.php";
$name = htmlspecialchars($_POST["name"]);

if (!empty($name)) {
    $sql = "INSERT INTO categories(name) VALUES('$name')";
    $result = mysqli_query($link, $sql) or die("Query failed");
    
    Header("Location: uspex.php?i=1");
} else {
    echo '<p style="color: red; font-size: 50px; font-weight: bold;">Заполните все поля!</p>';
    echo '<a href="vvod_categories.php">Вернуться</a>';
}


?>