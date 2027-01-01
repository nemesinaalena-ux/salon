<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title>Вход - Салон красоты</title>
        <link rel="stylesheet" href="css/style.css">
</head>
<body>
     <div class="container">
    <h1>Вход в систему</h1>
    <form action="../Backend/login_handler.php" method="post">
        <label>Логин: <input type="text" name="login" required></label>
        <label>Пароль: <input type="password" name="password" required></label>
        <button type="submit">Войти</button>
</form>

<p><a href="register.php">Нет аккаунта? Зарегистрироваться</a></p>
</body>
</html>