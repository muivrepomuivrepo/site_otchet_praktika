<?php
require_once __DIR__ . '/includes/bootstrap.php';

$slug = trim($_GET['slug'] ?? '');
$stmt = db()->prepare('SELECT * FROM articles WHERE slug = ?');
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) {
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $article['title'];
$sectionUrl = $article['type'] === 'news' ? 'news.php' : 'activities.php';
$sectionName = $article['type'] === 'news' ? 'Новости' : 'Деятельность';

require __DIR__ . '/includes/header.php';
?>

<section class="page-header article-header">
    <div class="container">
        <span class="tag"><?= e($article['category']) ?></span>
        <h1><?= e($article['title']) ?></h1>
    </div>
</section>

<div class="container breadcrumb">
    <a href="index.php">Главная</a> /
    <a href="<?= $sectionUrl ?>"><?= $sectionName ?></a> /
    <?= e($article['title']) ?>
</div>

<section class="section section-after-breadcrumb">
    <div class="container content-layout">
        <article class="card article-body">
            <div class="article-meta">Опубликовано <?= e(format_date($article['published_at'])) ?></div>
            <p><strong><?= e($article['excerpt']) ?></strong></p>
            <?= $article['body'] ?>
        </article>

        <aside class="sidebar card">
            <h2>Полезно знать</h2>
            <p>При обнаружении лесного пожара звоните по номеру 112.</p>
            <a href="contacts.php#message">Отправить обращение</a>
        </aside>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
