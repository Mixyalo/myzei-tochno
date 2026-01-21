<!DOCTYPE html>
<html lang="ru">
    <?php
        session_start();
        include 'config.php';
        if (!isset($_SESSION['user_id'])) {
            header("Location: vhod.php");
            exit;
        }
        $user_name = $_SESSION['user_name'];  // Или запросите из БД заново
    ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль пользователя</title>
    <link rel="stylesheet" href="./css/Polizovateli.css">
</head>
<body>

    <header>
        <div class="logo-container">
            <img src="./galerei/logo.jpg" alt="Логотип">
        </div>
        <nav >
            <a href="contact.php" class="nav-link">КОНТАКТЫ</a>
            <a href="Afisha.php" class="nav-link">АФИША</a>
            <a href="galerei.php" class="nav-link">ГАЛЕРЕЯ</a>
            <a href="index.php" class="nav-link">ГЛАВНАЯ</a>
            <a href="news.php" class="nav-link">НОВОСТИ</a>
        </nav>
    </header>

    <div class="header-placeholder"></div>

    <main>
        <section class="profile-section">
            <div class="user-profile">
                <div class="user-avatar">
                    <img src="./galerei/logo.jpg" alt="Аватар пользователя">
                </div>
                <div class="user-info">
                    <h2><?php echo htmlspecialchars($user_name); ?></h2>
                    <p>Ближайших записей нет</p>
                    <form action="logout.php" method="post">
                        <button type="button" class="profile-button" onclick="window.location.href='index.php'>Выйти</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

</body>
</html>