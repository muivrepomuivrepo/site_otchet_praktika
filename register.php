<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (current_user()) {
    header('Location: account.php');
    exit;
}

$pageTitle = 'Регистрация';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {
        $errors[] = 'Логин должен содержать от 4 до 30 латинских букв, цифр или знаков подчёркивания.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Укажите корректный email.';
    }

    if (strlen($fullName) < 3) {
        $errors[] = 'Укажите ФИО.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Пароль должен содержать не менее 8 символов.';
    }

    if (!$errors) {
        try {
            $stmt = db()->prepare("INSERT INTO users(username, email, password_hash, full_name, role) VALUES(?, ?, ?, ?, 'user')");
            $stmt->execute([
                $username,
                $email,
                password_hash($password, PASSWORD_DEFAULT),
                $fullName
            ]);

            $_SESSION['user_id'] = db()->lastInsertId();
            $_SESSION['flash'] = [
                'type' => 'success',
                'text' => 'Учётная запись создана.'
            ];

            header('Location: account.php');
            exit;
        } catch (PDOException $error) {
            $errors[] = 'Такой логин или email уже используется.';
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Регистрация</h1>
        <p>Создание учётной записи пользователя.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form class="card form-card" method="post">
            <h2>Новая учётная запись</h2>

            <?php if ($errors): ?>
                <div class="alert alert-error" role="alert">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

            <div class="form-grid">
                <div class="field field-full">
                    <label for="full_name">ФИО</label>
                    <input id="full_name" name="full_name" maxlength="120" value="<?= e($_POST['full_name'] ?? '') ?>" required>
                </div>

                <div class="field">
                    <label for="username">Логин</label>
                    <input id="username" name="username" maxlength="30" pattern="[a-zA-Z0-9_]{4,30}" value="<?= e($_POST['username'] ?? '') ?>" required>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" maxlength="120" value="<?= e($_POST['email'] ?? '') ?>" required>
                </div>

                <div class="field field-full">
                    <label for="password">Пароль</label>
                    <input id="password" name="password" type="password" minlength="8" required>
                </div>

                <div class="field field-full">
                    <button class="btn btn-primary" type="submit">Зарегистрироваться</button>
                </div>
            </div>
        </form>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
