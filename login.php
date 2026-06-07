<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (current_user()) {
    header('Location: account.php');
    exit;
}

$pageTitle = 'Вход';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = db()->prepare('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1');
    $stmt->execute([$login, $login]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['flash'] = [
            'type' => 'success',
            'text' => 'Вы вошли в личный кабинет.'
        ];

        header('Location: account.php');
        exit;
    }

    $error = 'Неверный логин или пароль.';
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Вход</h1>
        <p>Личный кабинет пользователей и сотрудников департамента.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form class="card form-card form-card-small" method="post">
            <h2>Войти в учётную запись</h2>

            <?php if ($error): ?>
                <div class="alert alert-error" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

            <div class="field">
                <label for="login">Логин или email</label>
                <input id="login" name="login" autocomplete="username" value="<?= e($_POST['login'] ?? '') ?>" required>
            </div>

            <div class="field">
                <label for="password">Пароль</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>

            <div class="button-row form-buttons">
                <button class="btn btn-primary" type="submit">Войти</button>
                <a class="btn btn-outline" href="register.php">Регистрация</a>
            </div>

            <div class="login-data">
                <strong>Учётные записи для проверки:</strong>
                <span>admin / Admin123!</span>
                <span>employee / Staff123!</span>
                <span>visitor / User123!</span>
            </div>
        </form>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
