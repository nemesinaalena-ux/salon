<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title>Регистрация - Салон красоты</title>
        <link rel="stylesheet" href="css/style.css">
</head>
<body>
     <div class="container">
    <h1>Создание аккаунта</h1>
    
    <form action="../Backend/register_handler.php" method="post">
        <label>Логин: <input type="text" name="login" required></label>
        <label>Пароль: <input type="password" name="password" required></label>
        <label>ФИО: <input type="text" name="full_name" required></label>
        <label>Телефон: <input type="text" name="phone" required></label>
        <label>Email: <input type="email" name="email" required></label>
        <button type="submit" style="margin-top: 15px;">Зарегистрироваться</button>
</form>

<p style="text-align: center; margin-top: 20px;">
    <a href="login.php">Уже есть аккаунт? Войти</a>
</p>
</div>
</body>
</html>