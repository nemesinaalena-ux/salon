<?php
session_start();
$is_logged_in = isset($_SESSION['user_id']) ? 'true' : 'false';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Салон красоты "Alena"</title>
    <link rel="stylesheet" href="css/style.css">
        <style>
        .site-footer {
            background-color: #222 !important;
            color: #ccc !important;
            padding: 40px 20px 20px 20px !important;
            margin-top: 50px !important;
            font-family: 'Segoe UI', Arial, sans-serif;
            width: 100%;
            box-sizing: border-box;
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
    <header class="main-header">
        <div class="logo">Салон "Alena"</div>
        <nav class="main-nav">
            <button class="nav-btn" onclick="openModal('works-modal')">Наши работы</button>
            <button class="nav-btn" onclick="openModal('services-modal')">Услуги</button>
            <button class="nav-btn" onclick="openModal('contacts-modal')">Контакты</button>
</nav>
        <div class="auth-buttons">
            <?php if ($is_logged_in == 'true'): ?>
                <a href="dashboard.php" class="btn-solid" style="text-decoration: none; padding: 8px 15px; display: inline-block;">Личный кабинет</a>
                <?php else: ?>
            <button onclick="openModal('login-modal')" class="btn-outline">Вход</button>
            <button onclick="openModal('register-modal')" class="btn-solid">Регистрация</button>
            <?php endif; ?>
        </div>
    </header>
    <div class="hero-section"> <div class="slider-container">
            <div class="slider">
                <img src="img/1.jpg" alt="Работа 1" class="slide active">
                <img src="img/2.jpg" alt="Работа 2" class="slide">
                <img src="img/3.jpg" alt="Работа 3" class="slide">
                <img src="img/4.jpg" alt="Работа 4" class="slide">
                <img src="img/5.jpg" alt="Работа 5" class="slide">
                <img src="img/6.jpg" alt="Работа 6" class="slide">
            </div>
            <button class="slider-btn prev" onclick="moveSlide(-1)">&#10094;</button>
            <button class="slider-btn next" onclick="moveSlide(1)">&#10095;</button>
        </div>
        <h1>Добро пожаловать в мир красоты</h1>
        <p>Запишитесь онлайн на любую услугу за пару кликов</p>
    </div>

   <div id="login-modal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal('login-modal')">&times;</span>
            <h2>Вход в систему</h2>
            <form action="../Backend/login_handler.php" method="post">
                <label>Логин: <input type="text" name="login" required></label>
                <label>Пароль: <input type="password" name="password" required></label>
                <button type="submit" class="btn-solid" style="width: 100%; margin-top: 15px;">Войти</button>
            </form>
        </div>
    </div>
   <div id="register-modal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal('register-modal')">&times;</span>
            <h2>Создание аккаунта</h2>
            <form action="../Backend/register_handler.php" method="post">
                <label>Логин: <input type="text" name="login" required></label>
                <label>Пароль: <input type="password" name="password" required></label>
                <label>ФИО: <input type="text" name="full_name" required></label>
                <label>Телефон: <input type="text" name="phone" required></label>
                <label>Email: <input type="email" name="email" required></label>
                <button type="submit" class="btn-solid" style="width: 100%; margin-top: 15px;">Зарегистрироваться</button>
            </form>
        </div>
    </div>
    <script>
        function openModal(id) {
            document.getElementById(id).style.display = 'flex';
        }
        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }
        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        }
         let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const totalSlides = slides.length;

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            if (index >= totalSlides) currentSlide = 0;
            if (index < 0) currentSlide = totalSlides - 1;
            slides[currentSlide].classList.add('active');
        }

        function moveSlide(step) {
            clearInterval(slideInterval);
            currentSlide += step;
            showSlide(currentSlide);
            slideInterval = setInterval(() => { moveSlide(1); }, 3000);
        }
        let slideInterval = (() => { moveSlide(1); }, 3000);

        const isLoggedIn = '<?php echo $is_logged_in; ?>';

        function tryToBook(serviceName) {
            if (isLoggedIn === 'true') {
                window.location.href = 'dashboard.php';
            } else {
                alert('Чтобы записаться на "' + serviceName + '", нужно войти или зарегистрироваться.');
                closeModal('services-modal');
                openModal('login-modal');
            }
        }
    </script>
    <div id="works-modal" class="modal" style="display: none;">
        <div class="modal-content" style="max-width: 800px; width: 90%;">
            <span class="close-btn" onclick="closeModal('works-modal')">&times;</span>
            <h2>Наши работы</h2>

            <div class="gallery-grid">
                <div class="gallery-category">
                    <img src="img/1.jpg" alt="Укладка">
                    <div class="category-title">Укладка</div>
</div>
                    <div class="gallery-category">
                    <img src="img/2.jpg" alt="Маникюр">
                    <div class="category-title">Маникюр</div>
</div>
                    <div class="gallery-category">
                    <img src="img/3.jpg" alt="Стрижка">
                    <div class="category-title">Стрижка</div>
</div>
                    <div class="gallery-category">
                    <img src="img/4.jpg" alt="Окрашивание">
                    <div class="category-title">Окрашивание</div>
</div>
                    <div class="gallery-category">
                    <img src="img/5.jpg" alt="Педикюр">
                    <div class="category-title">Педикюр</div>
</div>

</div>
</div>
</div>
<div id="services-modal" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 700px; width: 90%;">
        <span class="close-btn" onclick="closeModal('services-modal')">&times;</span>
        <h2>Выберите услугу</h2>
        <div class="services-grid" style="margin-top: 20px;">
        <div class="service-card" onclick="tryToBook('Укладка')">
            <h3>Укладка</h3>
            <p>От 1200 руб.</p>
            <button class="btn-solid" style="width: 100%; margin-top: 10px;">Записаться</button>
</div>
        <div class="service-card" onclick="tryToBook('Маникюр')">
            <h3>Маникюр</h3>
            <p>От 2000 руб.</p>
            <button class="btn-solid" style="width: 100%; margin-top: 10px;">Записаться</button>
</div>
         <div class="service-card" onclick="tryToBook('Стрижка')">
            <h3>Стрижка</h3>
            <p>От 1500 руб.</p>
            <button class="btn-solid" style="width: 100%; margin-top: 10px;">Записаться</button>
</div>
        <div class="service-card" onclick="tryToBook('Окрашивание')">
            <h3>Окрашивание</h3>
            <p>От 3000 руб.</p>
            <button class="btn-solid" style="width: 100%; margin-top: 10px;">Записаться</button>
</div>
        <div class="service-card" onclick="tryToBook('Педикюр')">
            <h3>Педикюр</h3>
            <p>От 1000 руб.</p>
            <button class="btn-solid" style="width: 100%; margin-top: 10px;">Записаться</button>
</div>
         <div class="service-card" onclick="tryToBook('Массаж')">
            <h3>Массаж</h3>
            <p>От 2000 руб.</p>
            <button class="btn-solid" style="width: 100%; margin-top: 10px;">Записаться</button>
</div>
</div>
</div>
</div>
<div id="contacts-modal" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 500px; width: 90%; text-align: center;">
        <span class="close-btn" onclick="closeModal('contacts-modal')">&times;</span>
        <h2>Наши контакты</h2>

        <div style="margin-top: 20px; font-size: 16px; line-height: 2;">
            <p>📍 <b>Адрес:</b> г. Санкт-Петербург, ул. Адмирала Трибуца, д. 10.</p>
            <p>📞 <b>Телефон:</b> +7 (999) 123-45-67</p>
            <p>📧 <b>Email</b> info@alena-salon.ru</p>
            <p>⏰ <b>Режим работы</b> Ежедневно с 9:00 до 21:00</p>
</div>
        <div style="margin-top: 25px;">
            <p style="font-size: 14px; color: #666;">Мы находимся в самом центре города. Ждём вас!</p>
</div>
</div>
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