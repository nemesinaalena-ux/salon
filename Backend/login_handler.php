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

$login = $_POST['login'];
$password_plain = $_POST['password'];

if (empty($login) || empty($password_plain)) {
    die("Ошибка: Введите логин и пароль.");
}

$stmt = $conn->prepare("SELECT * FROM users WHERE login = ?");
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0) {
    die("Ошибка: Пользователь с таким логином не найден. <a href='../Frontend/login.php'>Назад</a> ");
}

$user_data = $result->fetch_assoc();

if (password_verify($password_plain, $user_data['password_hash'])) {
    $_SESSION['user_id'] = $user_data['id'];
    $_SESSION['user_login'] = $login;
    $_SESSION['user_role'] = $user_data['role'];

    header("Location: ../Frontend/dashboard.php");
    exit();
} else {
    die("Ошибка: Неверный пароль. <a href='../Frontend/login.php'>Назад</a>");
}

$conn->close();
?>