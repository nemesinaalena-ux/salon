-- ==========================================
-- SQL-скрипт для базы данных салона красоты "Alena"
-- СУБД: MySQL / MariaDB
-- ==========================================

-- Создаем базу данных (если её нет)
CREATE DATABASE IF NOT EXISTS `salon_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `salon_db`;

-- ==========================================
-- 1. Таблица пользователей (users)
-- ==========================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `login` VARCHAR(50) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `role` ENUM('user', 'admin') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `login` (`login`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- 2. Таблица услуг (services)
-- ==========================================
CREATE TABLE IF NOT EXISTS `services` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `price` DECIMAL(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- 3. Таблица записей (bookings)
-- ==========================================
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `service_id` INT NOT NULL,
  `booking_date` DATE NOT NULL,
  `booking_time` TIME NOT NULL,
  `status` ENUM('new', 'confirmed', 'completed', 'cancelled') NOT NULL DEFAULT 'new',
  `comment` TEXT DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `service_id` (`service_id`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- 4. Заполняем таблицу услуг (базовые данные)
-- ==========================================
INSERT INTO `services` (`id`, `name`, `price`) VALUES
(1, 'Стрижка', 1500.00),
(2, 'Маникюр', 2000.00),
(3, 'Укладка', 1200.00),
(4, 'Окрашивание', 3000.00),
(5, 'Педикюр', 1000.00),
(6, 'Массаж', 2000.00);

-- ==========================================
-- 5. Создаем администратора (логин: admin, пароль: admin12345)
-- (Хеш пароля сгенерирован через password_hash)
-- ==========================================
INSERT INTO `users` (`login`, `password_hash`, `full_name`, `phone`, `email`, `role`) VALUES
('admin', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdBmV2x/bB3N3qK8u', 'Администратор', '+79990000000', 'admin@alena-salon.ru', 'admin');

-- ==========================================
-- Конец скрипта
-- ==========================================