<!DOCTYPE html>
<html lang="ru">
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 1) {
    header("Location: vhod.php");
    exit;
}

$stmt = $pdo->query("SELECT id, name FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список пользователей</title>
    <link rel="stylesheet" href="./css/Adminka.css">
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
        </nav>
    </header>

    <div class="header-placeholder"></div>

    <main>
        <div class="user-list-container">
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                    <div class="user-card">
                        <div class="user-id">ID: <span><?php echo $user['id']; ?></span></div>
                        <div class="user-name"><?php echo htmlspecialchars($user['name']); ?></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Нет пользователей.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>