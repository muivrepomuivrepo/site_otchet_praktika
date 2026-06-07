<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Услуги';
$items = db()->query('SELECT * FROM services ORDER BY id')->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Услуги</h1>
        <p>Информация о доступных способах обращения и результатах предоставления услуг.</p>
    </div>
</section>

<div class="container breadcrumb">
    <a href="index.php">Главная</a> / Услуги
</div>

<section class="section section-after-breadcrumb">
    <div class="container grid grid-2">
        <?php foreach ($items as $item): ?>
            <article class="card service-card">
                <div class="icon-box">📄</div>
                <h2><?= e($item['title']) ?></h2>
                <p><?= e($item['description']) ?></p>
                <dl>
                    <dt>Получатели</dt>
                    <dd><?= e($item['audience']) ?></dd>
                    <dt>Срок</dt>
                    <dd><?= e($item['term_text']) ?></dd>
                    <dt>Результат</dt>
                    <dd><?= e($item['result_text']) ?></dd>
                </dl>
                <a class="btn btn-outline" href="contacts.php#message">Подать обращение</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
