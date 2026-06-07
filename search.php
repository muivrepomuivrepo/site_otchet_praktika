<?php
require_once __DIR__ . '/includes/bootstrap.php';

$q = trim($_GET['q'] ?? '');
$pageTitle = 'Поиск';
$results = [];

if (strlen($q) >= 2) {
    $like = '%' . $q . '%';
    $stmt = db()->prepare('SELECT title, slug, excerpt, category, published_at FROM articles WHERE title LIKE ? OR excerpt LIKE ? OR body LIKE ? ORDER BY published_at DESC');
    $stmt->execute([$like, $like, $like]);
    $results = $stmt->fetchAll();
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Поиск по сайту</h1>
        <p>Поиск по новостям и материалам о деятельности.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form class="card search-form" method="get" role="search">
            <div class="field">
                <label for="query">Поисковый запрос</label>
                <input id="query" name="q" type="search" value="<?= e($q) ?>" minlength="2" required>
            </div>
            <button class="btn btn-primary" type="submit">Найти</button>
        </form>

        <?php if ($q && strlen($q) < 2): ?>
            <div class="alert alert-warning">Введите не менее двух символов.</div>
        <?php elseif ($q): ?>
            <div class="results-heading">
                <h2>Результаты поиска</h2>
                <span>Найдено: <?= count($results) ?></span>
            </div>

            <?php if (!$results): ?>
                <div class="empty">Ничего не найдено. Попробуйте изменить запрос.</div>
            <?php endif; ?>

            <?php foreach ($results as $item): ?>
                <article class="search-result">
                    <span class="tag"><?= e($item['category']) ?></span>
                    <h2><a href="article.php?slug=<?= e($item['slug']) ?>"><?= e($item['title']) ?></a></h2>
                    <p><?= e($item['excerpt']) ?></p>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
