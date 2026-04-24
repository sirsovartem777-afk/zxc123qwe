<?php
session_start();
include "bdconnect.php";

$user = null;

if (isset($_SESSION["user_id"])) {
    $id_user = $_SESSION["user_id"];
    $user_query = mysqli_query($link, "SELECT * FROM users WHERE id_user = '$id_user'");
    $user = mysqli_fetch_array($user_query);
}
?>