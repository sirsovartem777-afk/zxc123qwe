<?php
include "bdconnect.php";
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = mysqli_real_escape_string($link, $_POST['login']);
    $password = $_POST['password'];
    
    // Ищем пользователя по логину
    $sql = "SELECT * FROM users WHERE login = '$login'";
    $result = mysqli_query($link, $sql);
    
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Проверяем пароль (хешированный)
        if (password_verify($password, $row['hash'])) {
            // ВХОД УСПЕШЕН
            $_SESSION['user_id'] = $row['id_user'];
            $_SESSION['user_login'] = $row['login'];
            $_SESSION['user_name'] = $row['name'];
            
            header("Location: index.php");
            exit;
        } else {
            $error = "Неверный пароль";
        }
    } else {
        $error = "Пользователь не найден";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .error { color: red; }
        input { padding: 8px; margin: 5px 0; width: 200px; }
        button { padding: 8px 15px; background: #4CAF50; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Вход</h1>
    
    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <input type="text" name="login" placeholder="Логин" required><br>
        <input type="password" name="password" placeholder="Пароль" required><br>
        <button type="submit">Войти</button>
    </form>
    
    <br>
    <a href="registr.php">Регистрация</a>
</body>
</html>