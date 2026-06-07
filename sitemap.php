<?php
$pageTitle = 'Карта сайта';
require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Карта сайта</h1>
        <p>Перечень основных разделов и страниц.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card sitemap-card">
            <ul class="sitemap-list">
                <li><a href="index.php">Главная</a></li>
                <li><a href="about.php">О департаменте</a></li>
                <li>
                    <a href="activities.php">Деятельность</a>
                    <ul>
                        <li><a href="activities.php?category=Лесовосстановление">Лесовосстановление</a></li>
                        <li><a href="activities.php?category=Охрана+лесов">Охрана лесов</a></li>
                        <li><a href="activities.php?category=Пожарная+безопасность">Пожарная безопасность</a></li>
                    </ul>
                </li>
                <li><a href="news.php">Новости</a></li>
                <li><a href="services.php">Услуги</a></li>
                <li><a href="documents.php">Документы</a></li>
                <li><a href="contacts.php">Контакты</a></li>
                <li><a href="search.php">Поиск</a></li>
                <li><a href="account.php">Личный кабинет</a></li>
                <li><a href="register.php">Регистрация</a></li>
            </ul>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
