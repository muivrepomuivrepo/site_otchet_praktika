<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Контакты';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (strlen($name) < 2) {
        $errors[] = 'Укажите имя.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Укажите корректный email.';
    }

    if (strlen($subject) < 3) {
        $errors[] = 'Укажите тему обращения.';
    }

    if (strlen($message) < 10) {
        $errors[] = 'Текст обращения должен содержать не менее 10 символов.';
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO messages(name, email, subject, message) VALUES(?, ?, ?, ?)');
        $stmt->execute([$name, $email, $subject, $message]);

        $_SESSION['flash'] = [
            'type' => 'success',
            'text' => 'Обращение отправлено.'
        ];

        header('Location: contacts.php#message');
        exit;
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Контакты</h1>
        <p>Свяжитесь с департаментом или направьте электронное обращение.</p>
    </div>
</section>

<div class="container breadcrumb">
    <a href="index.php">Главная</a> / Контакты
</div>

<section class="section section-after-breadcrumb">
    <div class="container grid grid-3 contact-cards">
        <article class="card">
            <div class="icon-box">📍</div>
            <h2>Адрес</h2>
            <p><?= e($config['site']['address']) ?></p>
        </article>

        <article class="card">
            <div class="icon-box">☎</div>
            <h2>Телефон</h2>
            <p>
                <a href="tel:+70001234567"><?= e($config['site']['phone']) ?></a><br>
                Пн–Пт, 09:00–18:00
            </p>
        </article>

        <article class="card">
            <div class="icon-box">✉</div>
            <h2>Электронная почта</h2>
            <p><a href="mailto:<?= e($config['site']['email']) ?>"><?= e($config['site']['email']) ?></a></p>
        </article>
    </div>
</section>

<section id="message" class="section alt form-section">
    <div class="container">
        <div class="section-heading">
            <div>
                <h2>Электронное обращение</h2>
                <p>Заполните форму. Сообщение будет доступно сотруднику в личном кабинете.</p>
            </div>
        </div>

        <?php if ($errors): ?>
            <div class="alert alert-error" role="alert">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="card form-card" method="post">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

            <div class="form-grid">
                <div class="field">
                    <label for="name">Имя</label>
                    <input id="name" name="name" maxlength="120" value="<?= e($_POST['name'] ?? '') ?>" required>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" maxlength="120" value="<?= e($_POST['email'] ?? '') ?>" required>
                </div>

                <div class="field field-full">
                    <label for="subject">Тема</label>
                    <input id="subject" name="subject" maxlength="180" value="<?= e($_POST['subject'] ?? '') ?>" required>
                </div>

                <div class="field field-full">
                    <label for="messageText">Сообщение</label>
                    <textarea id="messageText" name="message" maxlength="3000" required><?= e($_POST['message'] ?? '') ?></textarea>
                </div>

                <div class="field field-full">
                    <button class="btn btn-primary" type="submit">Отправить обращение</button>
                </div>
            </div>
        </form>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
