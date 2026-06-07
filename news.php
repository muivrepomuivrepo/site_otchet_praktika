<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Новости';
$items = db()->query("SELECT * FROM articles WHERE type = 'news' ORDER BY published_at DESC")->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Новости</h1>
        <p>События, объявления и важная информация департамента.</p>
    </div>
</section>

<div class="container breadcrumb">
    <a href="index.php">Главная</a> / Новости
</div>

<section class="section section-after-breadcrumb">
    <div class="container news-list">
        <?php foreach ($items as $item): ?>
            <article class="news-item">
                <time datetime="<?= e($item['published_at']) ?>"><?= e(format_date($item['published_at'])) ?></time>
                <div>
                    <span class="tag"><?= e($item['category']) ?></span>
                    <h2><a href="article.php?slug=<?= e($item['slug']) ?>"><?= e($item['title']) ?></a></h2>
                    <p><?= e($item['excerpt']) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
