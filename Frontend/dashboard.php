<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title>Личный кабинет - Салон красоты</title>
        <link rel="stylesheet" href="css/style.css">
        <style>
            .bookings-grid {
            display: grid !important;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px !important;
            margin-top: 20px;
            width: 100%;
            }
            .booking-card {
            margin-bottom: 0 !important;
            }
            </style>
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
<body style="background-image: none !important; margin: 0;">
<div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-image: url('img/7.jpg'); background-size: cover; background-position: center; z-index: -2;"></div>
    <div class="container" style="background-color: rgba(255, 255, 255, 0.2) !important; box-shadow: none;">
        <header class="main-header" style="width: 90%; max-width: 900px; margin: 20px auto; background: rgba(255, 255, 255, 0.9); border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 15px 20px; display: flex; justify-content: space-between; align-items: center;">
            <div class="logo" style="font-size: 20px; font-weight: bold; color: #0057B7;">Салон Alena</div>

            <div style="display: flex; gap: 10px;">
                <a href="index.php" style="background-color: #0057B7; color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; font-weight: bold; font-size: 14px;">На главную</a>
                <a href="#" onclick="document.getElementById('new-booking-modal').style.display='flex'; return false;" class="btn-solid" style="text-decoration: none; padding: 8px 15px; font-size: 14px; margin-right: 10px; background-color: #d4af37;">Записаться</a>
                <a href="../Backend/logout.php" style="background-color: transparent; color: #dc3545; border: 2px solid #dc3545; text-decoration: none; padding: 6px 15px; border-radius: 5px; font-weight: font-size: 14px;">Выйти</a>
</div>
</header>
    <h1>Личный кабинет</h1>

    <p>Добро пожаловать, <?php echo $_SESSION['user_login']; ?>!</p>

    <?php

    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "salon_db";
    $conn = new mysqli($host, $user, $password, $dbname);

    if ($conn->connect_error) {
        die("Ошибка подключения: " . $conn->connect_error);
    }

    $current_user_id = $_SESSION['user_id'];
    $view = isset($_GET['view']) ? $_GET['view'] : 'active';
    $status_condition = ($view == 'history') ? "bookings.status = 'cancelled'" : "bookings.status != 'cancelled'";
    $limit = 4;
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;
    $stmt = $conn->prepare("SELECT bookings.*, services.name AS service_name
    FROM bookings
    JOIN services ON bookings.service_id = services.id
    WHERE bookings.user_id = ? AND $status_condition
    LIMIT ? OFFSET ?");

    $count_sql = "SELECT COUNT(*) as total FROM bookings WHERE user_id = ? AND status " . ($view == 'history' ? "= 'cancelled'" : "!= 'cancelled'");
    $count_stmt = $conn->prepare($count_sql);
    $count_stmt->bind_param("i", $current_user_id);
    $count_stmt->execute();
    $total_rows = $count_stmt->get_result()->fetch_assoc()['total'];
    $total_pages = ceil($total_rows / $limit);

    $stmt->bind_param("iii", $current_user_id, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    ?>

    <h2>Мои записи</h2>
        <div style="margin: 20px 0;">
        <a href="dashboard.php?view=active" style="display: inline-block; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; <?php echo (!isset($_GET['view']) || $_GET['view'] == 'active') ? 'background-color: #d4af37; color: white;' : 'background-color: #eee; color: #333;'; ?>">Активные записи</a>
        <a href="dashboard.php?view=history" style="display: inline-block; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-left: 10px; <?php echo (isset($_GET['view']) && $_GET['view'] == 'history') ? 'background-color: #d4af37; color: white;' : 'background-color: #eee; color: #333;'; ?>">История (отменённые)</a>
    </div>
<?php
if ($result->num_rows > 0) {
    echo '<div class="bookings-grid">';
    while($row = $result->fetch_assoc()) {
    
    echo '<div class="booking-card">';
    echo '<div class="booking-header">';
    echo '<h3>' . $row['service_name'] . '</h3>';
    echo '</div>';
    echo '<div class="booking-details">';
    echo '<p>📅' . date('d.m.Y', strtotime($row['booking_date'])) . ' &nbsp;&nbsp; 🕒' . date('H:i' , strtotime($row['booking_time'])) . '</p>';
    if ($row['status'] == 'cancelled') {
    echo '<p style="color: red; font-weight: bold; margin-top: 10px;">❌ Запись отменена</p>';
}
    echo '<p>📍 г. Санкт-Петербург, ул. Адмирала Трибуца, д. 10 <br>
    (Салон красоты "Alena")</p>';

    if (!empty($row['comment'])) {
        echo '<p class="booking-comment">💬' . $row['comment'] . '</p>';
    }
    echo '</div>';

     if ($view == 'active') {
    echo '<div style="margin-top: 15px; text-align: right;">';
    echo '<form action="../Backend/cancel_booking.php" method="post" style="margin: 0;">';
    echo '<input type="hidden" name="booking_id" value="' . $row['id'] . '">';
    echo '<button type="submit" style="background-color: #dc3545; color: white; padding: 5px 10px; font-size: 14px; border: none; border-radius: 5px; cursor: pointer;">Отменить</button>';
    echo '</form>';
    echo '</div>';
}
        echo '</div>';
    } echo '</div>';


    if ($total_pages > 1): ?>
        <div style="text-align: center; margin: 20px 0;">
            <?php if ($page > 1): ?>
                <a href="?view=<?php echo $view; ?>&page=<?php echo $page - 1; ?>" style="padding: 8px 15px; background: #0057B7; color: white; text-decoration: none; border-radius: 5px; margin-right: 10px;">&larr; Назад</a>
            <?php endif; ?>

            <span style="font-weight: bold; color: #333; background: rgba(255,255,255,0.7); padding: 8px 15px; border-radius: 5px;">Страница <?php echo $page; ?> из <?php echo $total_pages; ?></span>

            <?php if ($page < $total_pages): ?>
                <a href="?view=<?php echo $view; ?>&page=<?php echo $page + 1; ?>" style="padding: 8px 15px; background: #0057B7; color: white; text-decoration: none; border-radius: 5px; margin-left: 10px;">Вперед &rarr;</a>
            <?php endif; ?>
        </div>
    <?php endif;

} else {
    echo "<p>У вас пока нет записей.</p>";
}
?>

    <div id="new-booking-modal" class="modal" style="display: none;">
        <div class="modal-content" style="max-width: 500px; max-height: 90vh; overflow-y: auto;">
            <span class="close-btn" onclick="closeModal('new-booking-modal')">&times;</span>
            <h2>Новая запись</h2>

            <form action="../Backend/add_booking_handler.php" method="post">
                <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">

                <label>Выберите услугу:</label>
                <select name="service_id" required style="width: 100%; padding: 10 px; margin-bottom: 15px;">
                    <option value="">-- Выберите --</option>
                    <?php
                    $services_sql = "SELECT id, name FROM services";
                    $services_result = $conn->query($services_sql);
                    while($service = $services_result->fetch_assoc()) {
                    echo '<option value="' . $service['id'] . '">' . $service['name'] . '</option>';
                    }
                    ?>
                    </select>

                    <label>Дата:</label>
                    <input type="date" name="booking_date" required min="<?php echo date('Y-m-d'); ?>" style="width: 100%; padding: 10px; margin-bottom: 15px;">
                    
                    <label>Время:</label>
                    <style>
    .time-btn input[type="radio"] {
        display: none !important;
    }
    .time-btn span {
        display: inline-block;
        padding: 8px 12px;
        background-color: #f4f7f6;
        border: 2px solid #ccc;
        border-radius: 8px;
        font-weight: bold;
        color: #333;
        cursor: pointer;
        transition: 0.3s;
    }
    .time-btn input[type="radio"]:checked + span {
        background-color: #0057B7;
        border-color: #0057B7;
        color: white;
    }
      .time-options {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }
</style>
                    <div class="time-options">
                        <label class="time-btn"><input type="radio" name="booking_time" value="9:00" required><span>9:00</span></label>
                        <label class="time-btn"><input type="radio" name="booking_time" value="10:00"><span>10:00</span></label>
                        <label class="time-btn"><input type="radio" name="booking_time" value="11:00"><span>11:00</span></label>
                        <label class="time-btn"><input type="radio" name="booking_time" value="12:00"><span>12:00</span></label>
                        <label class="time-btn"><input type="radio" name="booking_time" value="13:00"><span>13:00</span></label>
                        <label class="time-btn"><input type="radio" name="booking_time" value="14:00"><span>14:00</span></label>
                        <label class="time-btn"><input type="radio" name="booking_time" value="15:00"><span>15:00</span></label>
                        <label class="time-btn"><input type="radio" name="booking_time" value="16:00"><span>16:00</span></label>
                        <label class="time-btn"><input type="radio" name="booking_time" value="17:00"><span>17:00</span></label>
                        <label class="time-btn"><input type="radio" name="booking_time" value="18:00"><span>18:00</span></label>
</div>
                    <label>Комментарий (необязательно):</label>
                    <input type="text" name="comment" style="width: 100%; padding: 10px; margin-bottom: 20px;">

                    <button type="submit" class="btn-solid" style="width: 100%; padding: 12px; font-size: 16px;">Создать запись</button>
                    </form>
                    </div>
                    </div>
                    
    <?php if (isset($_SESSION['message'])): ?>
         <div class="modal" id="toast-message" style="display: flex;">
            <div class="modal-content" style="text-align: center; max-width: 400px;">
                <h2 style="color: #28a745; margin-bottom: 15px;">Запись успешно отменена!</h2>
                <p style="font-size: 18px; margin-bottom: 20px;">
                    <?php
                    echo $_SESSION['message'];
                    unset($_SESSION['message']);
                    ?>
                    </p>
                    <button onclick="this.closest('.modal').style.display='none'" class="btn-solid" style="width: 100%;">Отлично</button>
    </div>
    </div>
    <?php endif; ?>
    <script>
        function openModal(id) {
            document.getElementById(id).style.display = 'flex';
        }
        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }
        </script>
            <!-- Подвал сайта -->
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