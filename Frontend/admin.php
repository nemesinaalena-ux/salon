<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title>Админ-панель - Салон красоты</title>
        <link rel="stylesheet" href="css/style.css">
            <style>
        .site-footer {
            background-color: #222 !important;
            color: #ccc !important;
            padding: 40px 20px 20px 20px !important;
            margin-top: 50px !important;
            width: 100%;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .footer-content {
            display: flex !important;
            justify-content: space-between !important;
            flex-wrap: wrap !important;
            max-width: 1000px !important;
            margin: 0 auto !important;
            gap: 20px !important;
        }
        .footer-section {
            flex: 1 !important;
            min-width: 250px !important;
        }
        .footer-section h3 {
            color: white !important;
            margin-bottom: 15px !important;
            font-size: 18px !important;
        }
        .footer-section p {
            margin: 5px 0 !important;
            font-size: 14px !important;
            color: #ccc !important;
        }
        .footer-section a {
            color: #ccc !important;
            text-decoration: none !important;
            font-size: 14px !important;
            font-weight: normal !important;
        }
        .footer-section a:hover {
            color: white !important;
            text-decoration: underline !important;
        }
        .footer-bottom {
            text-align: center !important;
            margin-top: 30px !important;
            padding-top: 20px !important;
            border-top: 1px solid #444 !important;
            font-size: 13px !important;
            color: #ccc !important;
        }
        .footer-bottom p {
            color: #ccc !important;
        }
    </style>
</head>
<body>
     <div class="container">
    <h1>Панель администратора</h1>
    <p>Вы вошли как: <?php echo $_SESSION['user_login']; ?></p>

    <?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "salon_db";

    $conn = new mysqli($host, $user, $password, $dbname);

    if ($conn->connect_error) {
        die("Ошибка подключения: " . $conn->connect_error);
    }
    ?>

    <h2>Все записи клиентов</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Клиент</th>
            <th>Услуга</th>
            <th>Дата</th>
            <th>Время</th>
            <th>Статус и действие</th>
</tr>

<?php
$sql = "SELECT bookings.*, users.full_name AS client_name, services.name AS service_name
FROM bookings
JOIN users ON bookings.user_id = users.id
JOIN services ON bookings.service_id = services.id
ORDER BY bookings.id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Ошибка запроса: " . $conn->error);
}
?>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['client_name'] . "</td>";
        echo "<td>" . $row['service_name'] . "</td>";
        echo "<td>" . $row['booking_date'] . "</td>";
        echo "<td>" . $row['booking_time'] . "</td>";
        ?>

        <td>
            <form action="../Backend/update_status.php" method="post" style="margin:0;">
                <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">

                <select name="new_status">
                    <option value="new" <?php if($row['status'] == 'new') echo 'selected'; ?>>Новая</option>
                    <option value="confirmed" <?php if($row['status'] == 'confirmed') echo 'selected'; ?>>Подтверждена</option>
                    <option value="completed" <?php if($row['status'] == 'completed') echo 'selected'; ?>>Выполнена</option>
                    <option value="cancelled" <?php if($row['status'] == 'cancelled') echo 'selected'; ?>>Отменена</option>
</select>  

<button type="submit">ОК</button>
</form>
</td>

<?php
echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6'>Записей пока нет.</td></tr>";
}
?>
</table>
</div>
    <footer class="site-footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Салон "Alena"</h3>
                <p>Ваша красота — наша работа.</p>
            </div>
            
            <div class="footer-section">
                <h3>Контакты</h3>
                <p>📍 г. Санкт-Петербург, ул. Адмирала Трибуца, д. 10</p>
                <p>📞 +7 (999) 123-45-67</p>
            </div>
            
            <div class="footer-section">
                <h3>Информация</h3>
                <a href="#" onclick="alert('Это учебный проект. Политика конфиденциальности в разработке.'); return false;">Политика конфиденциальности</a>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2024 Салон красоты "Alena". Все права защищены.</p>
        </div>
    </footer>
</body>
</html>