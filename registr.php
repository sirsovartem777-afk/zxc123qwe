<?php
include "bdconnect.php";
session_start();

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = mysqli_real_escape_string($link, $_POST['login']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $name = mysqli_real_escape_string($link, $_POST['name']);
    
    if ($password !== $confirm_password) {
        $error = "Пароли не совпадают";
    } else {
        // Проверка существования пользователя
        $check_sql = "SELECT id_user FROM users WHERE login = '$login'";
        $check_result = mysqli_query($link, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = "Пользователь с таким логином уже существует";
        } else {
            // ХЕШИРУЕМ пароль
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO users (login, hash, name) VALUES ('$login', '$hashed_password', '$name')";
            
            if (mysqli_query($link, $sql)) {
                $success = "Регистрация успешна! Теперь вы можете войти.";
            } else {
                $error = "Ошибка регистрации: " . mysqli_error($link);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .error { color: red; }
        .success { color: green; }
        input { padding: 8px; margin: 5px 0; width: 200px; }
        button { padding: 8px 15px; background: #4CAF50; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Регистрация</h1>
    
    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <input type="text" name="login" placeholder="Логин" required><br>
        <input type="password" name="password" placeholder="Пароль" required><br>
        <input type="password" name="confirm_password" placeholder="Подтвердите пароль" required><br>
        <input type="text" name="name" placeholder="Ваше имя" required><br>
        <button type="submit">Зарегистрироваться</button>
    </form>
    
    <br>
    <a href="login.php">Уже есть аккаунт? Войти</a>
</body>
</html>