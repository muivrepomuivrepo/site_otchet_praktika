<?php
http_response_code(404);

if (!isset($config)) {
    require_once __DIR__ . '/includes/bootstrap.php';
}

$pageTitle = 'Страница не найдена';
require __DIR__ . '/includes/header.php';
?>

<section class="section error-page">
    <div class="container">
        <div class="error-code">404</div>
        <h1>Страница не найдена</h1>
        <p>Возможно, адрес введён с ошибкой или страница была перемещена.</p>
        <div class="button-row error-buttons">
            <a class="btn btn-primary" href="index.php">На главную</a>
            <a class="btn btn-outline" href="sitemap.php">Карта сайта</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
