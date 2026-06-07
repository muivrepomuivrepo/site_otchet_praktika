<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Деятельность';
$categories = ['Лесовосстановление', 'Охрана лесов', 'Пожарная безопасность'];
$category = trim($_GET['category'] ?? '');

if ($category && in_array($category, $categories, true)) {
    $stmt = db()->prepare("SELECT * FROM articles WHERE type = 'activity' AND category = ? ORDER BY published_at DESC");
    $stmt->execute([$category]);
    $items = $stmt->fetchAll();
} else {
    $category = '';
    $items = db()->query("SELECT * FROM articles WHERE type = 'activity' ORDER BY published_at DESC")->fetchAll();
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Деятельность</h1>
        <p>Материалы о восстановлении, охране и защите лесов от пожаров.</p>
    </div>
</section>

<div class="container breadcrumb">
    <a href="index.php">Главная</a> / Деятельность
</div>

<section class="section section-after-breadcrumb">
    <div class="container content-layout">
        <div class="grid grid-2">
            <?php foreach ($items as $item): ?>
                <article class="card card-link">
                    <span class="tag"><?= e($item['category']) ?></span>
                    <h2><a href="article.php?slug=<?= e($item['slug']) ?>"><?= e($item['title']) ?></a></h2>
                    <p><?= e($item['excerpt']) ?></p>
                    <a href="article.php?slug=<?= e($item['slug']) ?>">Читать материал →</a>
                </article>
            <?php endforeach; ?>
        </div>

        <aside class="sidebar card">
            <h2>Категории</h2>
            <ul class="filter-list">
                <li><a class="<?= $category === '' ? 'active' : '' ?>" href="activities.php">Все материалы</a></li>
                <?php foreach ($categories as $itemCategory): ?>
                    <li>
                        <a class="<?= $category === $itemCategory ? 'active' : '' ?>" href="activities.php?category=<?= urlencode($itemCategory) ?>">
                            <?= e($itemCategory) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </aside>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
