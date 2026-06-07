<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Главная';
$news = db()->query("SELECT * FROM articles WHERE type = 'news' ORDER BY published_at DESC LIMIT 3")->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero-content">
        <span class="eyebrow">Лес — национальное достояние</span>
        <h1>Сохраняем, восстанавливаем, защищаем</h1>
        <p>Информационный портал о работе лесного хозяйства, мерах пожарной безопасности, государственных услугах и экологических проектах.</p>
        <div class="button-row">
            <a class="btn btn-primary" href="activities.php">Направления работы</a>
            <a class="btn btn-secondary" href="contacts.php#message">Сообщить о проблеме</a>
        </div>
    </div>
</section>

<section class="stats">
    <div class="container grid grid-4">
        <article class="card stat">
            <strong>3</strong>
            <span>ключевых направления</span>
        </article>
        <article class="card stat">
            <strong>15</strong>
            <span>материалов о деятельности</span>
        </article>
        <article class="card stat">
            <strong>5</strong>
            <span>доступных услуг</span>
        </article>
        <article class="card stat">
            <strong>112</strong>
            <span>единый номер помощи</span>
        </article>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="section-label">Деятельность</span>
                <h2>Главные направления</h2>
            </div>
            <a href="activities.php">Все материалы →</a>
        </div>

        <div class="grid grid-3">
            <article class="card card-link">
                <div class="icon-box">🌱</div>
                <h3>Лесовосстановление</h3>
                <p>Выращивание посадочного материала, создание лесных культур и уход за молодыми насаждениями.</p>
                <a href="activities.php?category=Лесовосстановление">Открыть раздел</a>
            </article>

            <article class="card card-link">
                <div class="icon-box">🛡️</div>
                <h3>Охрана лесов</h3>
                <p>Патрулирование, лесопатологический мониторинг и предупреждение нарушений.</p>
                <a href="activities.php?category=Охрана+лесов">Открыть раздел</a>
            </article>

            <article class="card card-link">
                <div class="icon-box">🔥</div>
                <h3>Пожарная безопасность</h3>
                <p>Профилактика возгораний, подготовка сил и информирование населения.</p>
                <a href="activities.php?category=Пожарная+безопасность">Открыть раздел</a>
            </article>
        </div>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="section-label">Актуально</span>
                <h2>Последние новости</h2>
            </div>
            <a href="news.php">Все новости →</a>
        </div>

        <div class="news-list">
            <?php foreach ($news as $item): ?>
                <article class="news-item">
                    <time datetime="<?= e($item['published_at']) ?>"><?= e(format_date($item['published_at'])) ?></time>
                    <div>
                        <span class="tag"><?= e($item['category']) ?></span>
                        <h3><a href="article.php?slug=<?= e($item['slug']) ?>"><?= e($item['title']) ?></a></h3>
                        <p><?= e($item['excerpt']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container grid grid-2">
        <article class="card action-card">
            <h2>Обнаружили пожар?</h2>
            <p>Немедленно позвоните по номеру <strong>112</strong>. Сообщите ориентиры, направление дыма и примерную площадь.</p>
            <a class="btn btn-primary" href="tel:112">Позвонить 112</a>
        </article>

        <article class="card action-card">
            <h2>Есть вопрос или обращение?</h2>
            <p>Отправьте сообщение через форму обратной связи. Сотрудник увидит его в личном кабинете.</p>
            <a class="btn btn-outline" href="contacts.php#message">Написать</a>
        </article>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
