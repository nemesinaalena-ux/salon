<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    die("Доступ запрещён.");
}

$host = "localhost";
$user = "root";
$password = "";
$dbname = "salon_db";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

$booking_id = $_POST['booking_id'];
$new_status = $_POST['new_status'];

$stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");

$stmt->bind_param("si", $new_status, $booking_id);

if ($stmt->execute()) {
    header("Location: ../Frontend/admin.php");
    exit();
} else {
    echo "Ошибка обновления: " . $stmt->error;
}

$conn->close();
?>