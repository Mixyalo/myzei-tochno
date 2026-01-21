<!DOCTYPE html>
<html lang="ru">
<?php
session_start();
include 'config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: Polizovateli.php");
        header("Location: Adminka.php");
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