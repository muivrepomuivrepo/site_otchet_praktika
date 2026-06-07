<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Документы';
$items = db()->query('SELECT * FROM documents ORDER BY doc_date DESC')->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Документы</h1>
        <p>Реестр нормативных, организационных и отчётных документов.</p>
    </div>
</section>

<div class="container breadcrumb">
    <a href="index.php">Главная</a> / Документы
</div>

<section class="section section-after-breadcrumb">
    <div class="container">
        <div class="card table-card">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Документ</th>
                            <th>Категория</th>
                            <th>Номер</th>
                            <th>Файл</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="nowrap"><?= e(format_date($item['doc_date'])) ?></td>
                                <td><?= e($item['title']) ?></td>
                                <td><?= e($item['category']) ?></td>
                                <td><?= e($item['doc_number']) ?></td>
                                <td>
                                    <?php if (!empty($item['file_url']) && $item['file_url'] !== '#'): ?>
                                        <a href="<?= e($item['file_url']) ?>">Открыть</a>
                                    <?php else: ?>
                                        <span class="muted">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
