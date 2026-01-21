<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Музейная страница</title>
    <link rel="stylesheet" href="./css/index.css">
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
            <a href="news.php" class="nav-link">НОВОСТИ</a>
            <a href="vhod.php" class="nav-link">ВХОД</a>
            <a href="vhod.php" class="nav-link">РЕГИСТРАЦИЯ</a>
        </nav>
    </header>

    <section class="mission-section">
        <div class="grid-container mission-grid">
            <div class="image-block">
                <img src="./galerei/muzei.png" alt="Здание музея">
            </div>
            <div class="text-block">
                <h2>Наша миссия:</h2>
                <p>"Изучать прошлое, конструировать будущее Находки и создавать впечатления, которые хочется повторить"</p>
            </div>
        </div>
    </section>

    <section class="program-section">
        <div class="grid-container program-grid">
            <div class="program-item">
                <h3>ВОЗЬМИ ДРУЗЕЙ - ИДИ В МУЗЕЙ!</h3>
                <p>ПРОГРАММА ВЫХОДНОГО ДНЯ</p>
                <img src="./galerei/21-22.png" alt="Изображение 1">
                <p>Программа выходного дня на 21-22 декабря (Музей, Вернисаж, Залив Восток)</p>
            </div>

            <div class="program-item">
                <h3>МАСТЕРСКАЯ ДЕДА МОРОЗА</h3>
                <p>Новогодние мастер-классы для всей семьи и для организованных групп детей:</p>
                <ul>
                    <li>Сказочные зимние певчаги</li>
                    <li>Мультустудия</li>
                    <li>Роспись блочных шаров</li>
                    <li>Символы нового года</li>
                </ul>
                <img src="./galerei/ded_moroz.jpg" alt="Изображение 2">
                <p>С 12 по 29 декабря<br>Предварительная запись: 7 426 69-97-23<br>Картина галерея "Вернисаж" ул. Находкинский проспект 22</p>
            </div>

            <div class="program-item">
                <h3>ВОЗЬМИ ДРУЗЕЙ - ИДИ В МУЗЕЙ!</h3>
                <p>ПРОГРАММА ВЫХОДНОГО ДНЯ</p>
                <img src="./galerei/14-15.png" alt="Изображение 3">
                <p>Программа выходного дня на 14-15 декабря (Музей, Вернисаж, Залив Восток)</p>
            </div>
        </div>
    </section>

    <section class="news-section">
        <div class="grid-container news-grid">
            <div class="news-item">
                <img src="./galerei/Odisei.png" alt="Новость 1">
                <p>Год для Музейно-выставочного центра г. Находка завершается выпуском сразу двух журналов!</p>
            </div>

            <div class="news-item">
                <img src="./galerei/Elechka.jpeg" alt="Новость 2">
                <p>«Новогодние хлопоты» в выставочном зале «Залив Восток»</p>
            </div>

            <div class="news-item">
                <img src="./galerei/Konstitucsia.jpg" alt="Новость 3">
                <p>«С Днем Конституции!»</p>
            </div>

            <div class="news-item">
                <img src="./galerei/Konuh_DR.jpg" alt="Новость 4">
                <p>12 декабря отмечает свой день рождения Фёдор Филиппович Конюхов.</p>
            </div>
        </div>
    </section>

    <section class="history-section">
        <div class="grid-container history-grid">
            <div class="history-item"><img src="./galerei/Korabl.jpg" alt="Историческое фото 1"></div>
            <div class="history-item"><img src="./galerei/Acspozicia.jpeg" alt="Историческое фото 2"></div>
            <div class="history-item"><img src="./galerei/KAPITAN_Boltin.jpg" alt="Историческое фото 3"></div>
            <div class="history-item"><img src="./galerei/Piano-.jpeg" alt="Историческое фото 4"></div>
            <div class="history-item"><img src="./galerei/deni podvodi.jpg" alt="Историческое фото 5"></div>
            <div class="history-item"><img src="./galerei/Kartina_Konuh.jpeg" alt="Историческое фото 6"></div>
        </div>
    </section>

    <section class="subscribe-section">
        <div class="subscribe-form">
            <input type="email" placeholder="Введите свою почту..." required>
            <input type="password" placeholder="Введите пароль" required>
            <button type="submit">Войти</button>
        </div>
        <p>"Изучать прошлое, конструировать будущее Находки и создавать впечатления, которые хочется повторить"</p>
    </section>

    <footer class="footer">
        <div class="contact-info">
            <div class="contact-column">
                <strong>Адрес:</strong><br>
                г. Находка, ул. Владивостокская, 6<br>
                Телефон:<br>
                8 (4238) 69-84-97<br>
                8-924-120-98-77<br>
                Часы работы:<br>
                Вт – Вс с 10:00 до 18:00<br>
                Выходной: понедельник
            </div>
            <div class="contact-column">
                <strong>E-mail:</strong><br>
                museum-nakhodka@yandex.ru<br>
                <a href="#">VKontakte</a>
                <a href="#">Telegram</a>
                <a href="#">Odnoklassniki</a>
            </div>
        </div>
    </footer>
</body>
</html>