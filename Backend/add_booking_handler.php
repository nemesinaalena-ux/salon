<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$dbname = "salon_db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

$user_id = $_POST['user_id'];
$service_id = $_POST['service_id'];
$booking_date = $_POST['booking_date'];
$booking_time = $_POST['booking_time'];
$comment = $_POST['comment'];

if (empty($user_id) || empty($service_id) || empty($booking_date) || empty($booking_time)) {
    die("Ошибка: Заполните все обязательные поля.");
}

$status = 'new';

$stmt = $conn->prepare("INSERT INTO bookings (user_id, service_id, booking_date, booking_time, status, comment) VALUES (?, ?, ?, ?, ?, ?)");

$stmt->bind_param("iissss", $user_id, $service_id, $booking_date, $booking_time, $status, $comment);

if ($stmt->execute()) {
    header("Location: ../Frontend/dashboard.php");
    exit();
} else {
    echo "Ошибка при создании записи: " . $stmt->error;
}

$conn->close();
?>