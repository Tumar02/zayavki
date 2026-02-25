<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Вход в систему</title>
</head>
<body>
    <h2>Вход в систему</h2>
    <form action="auth.php" method="POST">
        <input type="text" name="login" placeholder="Логин" required>
        <input type="password" name='password' placeholder="Пароль" required>
        <button type="submit">Войти</button>
    </form>
</body>
</html>