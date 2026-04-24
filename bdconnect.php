<?php
$host="localhost"; // имя сервера с MySQL
$user="rkjemysd"; //имя пользователя
$pass="Tyf2vd"; // пароль пользователя
$dbName="rkjemysd_m1"; // название базы данных
//Создать соединение с сервером и БД
$link = mysqli_connect($host, $user, $pass, $dbName) or die (mysqli_error());
?>