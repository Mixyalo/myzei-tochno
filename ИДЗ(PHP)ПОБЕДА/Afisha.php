<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Музейно-выставочный центр (АФИША)</title>
    <link rel="stylesheet" href="./css/afisha.css">
</head>
<body>
    <header class="header">
        <div class="logo">
            <img src="./galerei/logo.jpg" alt="Логотип">
        </div>
        <nav class="nav">
            <a href="contact.php" class="nav-link">КОНТАКТЫ</a>
            <a href="index.php" class="nav-link">ГЛАВНАЯ</a>
            <a href="galerei.php" class="nav-link">ГАЛЕРЕЯ</a>
            <a href="o nas.php" class="nav-link">ИСТОРИЯ</a>
            <a href="news.php" class="nav-link">НОВОСТИ</a>
            <a href="vhod.php" class="nav-link">ВХОД</a>
            <a href="Registr.php" class="nav-link">РЕГЕСТРАЦИЯ</a>
        </nav>
    </header>

    <main class="content">
        <div class="grid-container">
            <div class="grid-item">
                <h2>ПРОГРАММА ВЫХОДНОГО ДНЯ</h2>
                <p>ВОЗЬМИ ДРУЗЕЙ - ИДИ В МУЗЕЙ!</p>
                <img src="./galerei/21-22.png" alt="Изображение 1" class="main-image">
                <p>Программа выходного дня на 21-22 декабря (Музей, Вернисаж, Залив Восток)</p>
            </div>

            <div class="grid-item">
                <h2>МАСТЕРСКАЯ ДЕДА МОРОЗА</h2>
                <p>Новогодние мастер-классы для всей семьи и для организованных групп детей:</p>
                <ul>
                    <p>Сказочные зимние певчаги</p>
                    <p>Мультустудия</p>
                    <p>Роспись блочных шаров</p>
                    <p>Символы нового года</p>
                </ul>
                <img src="./galerei/ded_moroz.jpg" alt="Изображение 2" class="main-image">
                <p>С 12 по 29 декабря<br>Предварительная запись: 7 426 69-97-23<br>Картина галерея "Вернисаж" ул. Находкинский проспект 22</p>
            </div>

            <div class="grid-item">
                <h2>ПРОГРАММА ВЫХОДНОГО ДНЯ</h2>
                <p>ВОЗЬМИ ДРУЗЕЙ - ИДИ В МУЗЕЙ!</p>
                <img src="./galerei/14-15.png" alt="Изображение 3" class="main-image">
                <p>Программа выходного дня на 14-15 декабря (Музей, Вернисаж, Залив Восток)</p>
            </div>
        </div>
    </main>

    <div class="pagination">
        <button id="prev-page"><</button>
        <span id="page-numbers">
            <button class="page-number active">1</button>
            <button class="page-number">2</button>
            <button class="page-number">3</button>
        </span>
        <button id="next-page">></button>
    </div>

    <footer>
    </footer>
</body>
</html>