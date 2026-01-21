<!DOCTYPE html>
<html lang="ru">
<?php
session_start();
include 'config.php';
$error = '';

// Создание дефолтного админа, если он не существует (ID=1 будет у первого пользователя)
$admin_email = 'adminka@gmail.com';
$admin_password = 'adminka';  // Измените на сильный пароль в продакшене

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$admin_email]);
$admin = $stmt->fetch();

if (!$admin) {
    $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute(['Admin', $admin_email, $hashed_password]);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        // Проверка: если ID=1 (админ), редирект на Adminka.php, иначе на Polizovateli.php
        if ($user['id'] == 1) {
            header("Location: Adminka.php");
        } else {
            header("Location: Polizovateli.php");
        }
        exit;
    } else {
        $error = 'Неверный email или пароль.';
    }
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
    <link rel="stylesheet" href="./css/vhod.css">
    <style>
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <header>
        <div class="logo-container">
            <img src="./galerei/logo.jpg" alt="Логотип">
        </div>
        <nav>
            <a href="o nas.php" class="nav-link">О НАС</a>
            <a href="contact.php" class="nav-link">КОНТАКТЫ</a>
            <a href="Afisha.php" class="nav-link">АФИША</a>
            <a href="galerei.php" class="nav-link">ГАЛЕРЕЯ</a>
            <a href="index.php" class="nav-link">ГЛАВНАЯ</a>
            <a href="news.php" class="nav-link">НОВОСТИ</a>
            <a href="Registr.php" class="nav-link">РЕГИСТРАЦИЯ</a>
        </nav>
    </header>

    <main>
        <div class="login-form-container">
            <form action="vhod.php" method="post" class="login-form">
                <input type="email" name="email" placeholder="Введите свою почту..." required>
                <input type="password" name="password" placeholder="Введите пароль" required>
                <?php if ($error): ?>
                    <p class="error"><?php echo $error; ?></p>
                <?php endif; ?>
                <button type="submit" class="nav-link-login-button">Войти</button>
                <button type="button" class="register-button" onclick="window.location.href='Registr.php'">Зарегистрироваться</button>
            </form>
        </div>
    </main>
</body>
</html>