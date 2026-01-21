<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Адаптивный сайт</title>
    <link rel="stylesheet" href="./css/news.css">
</head>
<body>
    <header class="header">
        <div class="logo">
            <img src="./galerei/logo.jpg" alt="Логотип">
        </div>
        <nav class="nav">
            <a href="contact.php" class="nav-link">КОНТАКТЫ</a>
            <a href="Afisha.php" class="nav-link">АФИША</a>
            <a href="galerei.php" class="nav-link">ГАЛЕРЕЯ</a>
            <a href="o nas.php" class="nav-link">ИСТОРИЯ</a>
            <a href="index.php" class="nav-link">ГЛАВНАЯ</a>
            <a href="vhod.php" class="nav-link">ВХОД</a>
            <a href="Registr.php" class="nav-link">РЕГЕСТРАЦИЯ</a>
        </nav>
    </header>

    <main class="content">
        <div class="grid-container">
            <div class="grid-item">
                <img src="./galerei/Odisei.png" alt="Блок 1">
                <p>Год для Музейно-выставочного центра г. Находки завершается выпуском сразу двух журналов!</p>
            </div>
            <div class="grid-item">
                <img src="./galerei/Elechka.jpeg" alt="Блок 2">
                <p>«Новогодние хлопоты» в выставочном зале «Залив Восток»</p>
            </div>
            <div class="grid-item">
                <img src="./galerei/Konstitucsia.jpg" alt="Блок 3">
                <p>«С Днем Конституции!»</p>
            </div>
            <div class="grid-item">
                <img src="./galerei/Konuh_DR.jpg" alt="Блок 4">
                <p>12 декабря отмечает свой день рождения Фёдор Филиппович Конюхов.</p>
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

    <script src="script.js"></script>
</body>
</html>