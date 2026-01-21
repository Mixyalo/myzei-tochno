<!DOCTYPE html>
<html lang="ru">
<?php
    session_start();  // Стартуем сессию для автоматического логина
    include 'config.php';
    $error = '';
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if ($password !== $confirm_password) {
            $error = 'Пароли не совпадают.';
        } elseif (strlen($password) < 6) {
            $error = 'Пароль должен быть не менее 6 символов.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            try {
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                $stmt->execute([$name, $email, $hashed_password]);
                
                // Получаем ID нового пользователя
                $user_id = $pdo->lastInsertId();
                
                // Автоматический логин: сохраняем в сессию
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $name;
                
                // Устанавливаем сообщение успеха (без редиректа)
                $success = 'Регистрация успешна! Теперь вы можете перейти в профиль.';
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {  // Дубликат email
                    $error = 'Email уже зарегистрирован.';
                } else {
                    $error = 'Ошибка: ' . $e->getMessage();
                }
            }
        }
    }
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="./css/Registr.css">
    <style>
        .error { color: red; margin-bottom: 10px; }
        .success { color: green; margin-bottom: 10px; }
    </style>
</head>
<body>
    <header>
        <div class="logo-container">
            <img src="./galerei/logo.jpg" alt="Логотип">
        </div>
        <nav>
            <a href="contact.php" class="nav-link">КОНТАКТЫ</a>
            <a href="Afisha.php" class="nav-link">АФИША</a>
            <a href="galerei.php" class="nav-link">ГАЛЕРЕЯ</a>
            <a href="index.php" class="nav-link">ГЛАВНАЯ</a>
            <a href="news.php" class="nav-link">НОВОСТИ</a>
            <a href="vhod.php" class="nav-link">ВХОД</a>
        </nav>
    </header>

    <main>
        <div class="registration-form-container">
            <form action="Registr.php" method="post" class="registration-form">
                <input type="text" name="name" placeholder="Введите имя..." required>
                <input type="email" name="email" placeholder="Введите свою почту..." required>
                <input type="password" name="password" placeholder="Введите пароль" required>
                <input type="password" name="confirm_password" placeholder="Подтвердите пароль" required>
                <?php if ($error): ?>
                    <p class="error"><?php echo $error; ?></p>
                <?php endif; ?>
                <?php if ($success): ?>
                    <p class="success"><?php echo $success; ?></p>
                    <button type="button" class="profile-button" onclick="window.location.href='Polizovateli.php'">Перейти в профиль</button>
                <?php endif; ?>
                <button type="submit" class="register-button">Зарегистрироваться</button>
            </form>
        </div>
    </main>
</body>
</html>