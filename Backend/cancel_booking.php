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
$booking_id = $_POST['booking_id'];
$stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
$stmt->bind_param("i", $booking_id);

if ($stmt->execute()) {
    $_SESSION['message'] = "Запись успешно отменена!";
    header("Location: ../Frontend/dashboard.php");
    exit();
} else {
    echo "Ошибка отмены: " . $stmt->error;
}
$conn->close();
?>