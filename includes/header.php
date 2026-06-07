<?php
require_once __DIR__ . '/bootstrap.php';

$pageTitle = $pageTitle ?? $config['site']['name'];
$user = current_user();
$flash = flash_message();
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Информационный портал департамента лесного хозяйства: новости, деятельность, услуги и документы.">
    <title><?= e($pageTitle) ?> — <?= e($config['site']['short_name']) ?></title>
    <link rel="icon" href="assets/img/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/css/style.css?v=3">
    <link rel="stylesheet" href="assets/css/accessibility.css?v=3">
    <script>
        document.documentElement.dataset.theme = localStorage.getItem('siteTheme') || 'standard';
    </script>
</head>
<body>
<a class="skip-link" href="#main">Перейти к содержанию</a>

<header class="site-header">
    <div class="topbar">
        <div class="container topbar-inner">
            <span>Информационный портал лесного хозяйства</span>
            <div class="top-actions">
                <button id="accessibilityToggle" class="text-button" type="button" aria-pressed="false">
                    Версия для слабовидящих
                </button>
                <a href="sitemap.php">Карта сайта</a>
            </div>
        </div>
    </div>

    <div class="container branding">
        <a class="brand" href="index.php" aria-label="На главную">
            <img src="assets/img/logo.svg" alt="" width="62" height="62">
            <span>
                <strong><?= e($config['site']['short_name']) ?></strong>
                <small>Сохраняем леса для будущих поколений</small>
            </span>
        </a>

        <div class="header-contact">
            <a href="tel:+70001234567"><?= e($config['site']['phone']) ?></a>
            <span>Пн–Пт, 09:00–18:00</span>
        </div>
    </div>

    <nav class="main-nav" aria-label="Основная навигация">
        <div class="container nav-inner">
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mainMenu">
                Меню
            </button>

            <ul id="mainMenu">
                <li><a href="index.php"<?= active_nav('index.php') ?>>Главная</a></li>
                <li><a href="about.php"<?= active_nav('about.php') ?>>О департаменте</a></li>
                <li><a href="activities.php"<?= active_nav('activities.php') ?>>Деятельность</a></li>
                <li><a href="news.php"<?= active_nav('news.php') ?>>Новости</a></li>
                <li><a href="services.php"<?= active_nav('services.php') ?>>Услуги</a></li>
                <li><a href="documents.php"<?= active_nav('documents.php') ?>>Документы</a></li>
                <li><a href="contacts.php"<?= active_nav('contacts.php') ?>>Контакты</a></li>
                <li><a href="account.php"<?= active_nav('account.php') ?>><?= $user ? 'Кабинет' : 'Войти' ?></a></li>
            </ul>

            <form class="header-search" action="search.php" method="get" role="search">
                <label class="sr-only" for="headerSearch">Поиск по сайту</label>
                <input id="headerSearch" name="q" type="search" placeholder="Поиск" minlength="2" required>
                <button type="submit" aria-label="Найти">Найти</button>
            </form>
        </div>
    </nav>
</header>

<?php if ($flash): ?>
    <div class="container">
        <div class="alert alert-<?= e($flash['type']) ?>" role="status">
            <?= e($flash['text']) ?>
        </div>
    </div>
<?php endif; ?>

<main id="main">
