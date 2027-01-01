<?php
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
$full_name = $_POST['full_name'];
$phone = $_POST['phone'];
$email = $_POST['email'];

if (empty($login) || empty($password_plain) || empty($full_name) || empty($phone) || empty($email)) {
    die("Ошибка: Все поля обязательны для заполнения.");
}

if (strlen($password_plain) < 8) {
    die("Ошибка: Пароль должен быть не менее 8 символов.");
}

$password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

$stmt_check = $conn->prepare("SELECT id FROM users WHERE login = ?");
$stmt_check->bind_param("s", $login);
$stmt_check->execute();
$result = $stmt_check->get_result();

if ($result->num_rows > 0) {
    die("Ошибка: Пользователь с таким логином уже существует. <a href='../Frontend/register.php'>Вернуться назад</a>");
}

$role = 'user';
$stmt_insert = $conn->prepare("INSERT INTO users (login, password_hash, full_name, phone, email, role) VALUES (?, ?, ?, ?, ?, ?)");
$stmt_insert->bind_param("ssssss", $login, $password_hash, $full_name, $phone, $email, $role);

if ($stmt_insert->execute()) {
    header("Location: ../Frontend/login.php");
    exit();
} else {
    echo "Ошибка при регистрации: " . $stmt_insert->error;
}
$conn->close();
?>