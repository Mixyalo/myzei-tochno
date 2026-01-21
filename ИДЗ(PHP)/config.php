<?php
$host = 'localhost';
$dbname = 'myzei';
$user = 'root';  // Замените на вашего пользователя MySQL
$pass = '';  // Замените на пароль

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}
?>