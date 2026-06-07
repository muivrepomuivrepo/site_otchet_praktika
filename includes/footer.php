</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <section>
            <h2><?= e($config['site']['short_name']) ?></h2>
            <p>Охрана, защита и восстановление лесов Северного края.</p>
        </section>

        <section>
            <h2>Разделы</h2>
            <ul>
                <li><a href="activities.php">Деятельность</a></li>
                <li><a href="services.php">Услуги</a></li>
                <li><a href="documents.php">Документы</a></li>
            </ul>
        </section>

        <section>
            <h2>Контакты</h2>
            <address>
                <?= e($config['site']['address']) ?><br>
                <a href="mailto:<?= e($config['site']['email']) ?>"><?= e($config['site']['email']) ?></a><br>
                <?= e($config['site']['phone']) ?>
            </address>
        </section>
    </div>

    <div class="container footer-bottom">
        <span>© <?= date('Y') ?> <?= e($config['site']['short_name']) ?></span>
        <a href="sitemap.php">Карта сайта</a>
    </div>
</footer>

<script src="assets/js/app.js?v=3"></script>
</body>
</html>
