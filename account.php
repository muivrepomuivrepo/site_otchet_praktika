<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$pageTitle = 'Личный кабинет';
$user = current_user();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'create_user' && is_role('admin', 'staff')) {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $fullName = trim($_POST['full_name'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'user';

        if (!in_array($role, ['staff', 'user'], true)) {
            $role = 'user';
        }

        if (is_role('staff')) {
            $role = 'user';
        }

        if (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {
            $errors[] = 'Логин должен содержать от 4 до 30 латинских букв, цифр или знаков подчёркивания.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Укажите корректный email.';
        }

        if (strlen($fullName) < 3) {
            $errors[] = 'Укажите ФИО пользователя.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Пароль должен содержать не менее 8 символов.';
        }

        if (!$errors) {
            try {
                $stmt = db()->prepare('INSERT INTO users(username, email, password_hash, full_name, role) VALUES(?, ?, ?, ?, ?)');
                $stmt->execute([
                    $username,
                    $email,
                    password_hash($password, PASSWORD_DEFAULT),
                    $fullName,
                    $role
                ]);

                $_SESSION['flash'] = [
                    'type' => 'success',
                    'text' => 'Пользователь создан.'
                ];

                header('Location: account.php#users');
                exit;
            } catch (PDOException $error) {
                $errors[] = 'Пользователь с таким логином или email уже существует.';
            }
        }
    }

    if ($action === 'message_status' && is_role('admin', 'staff')) {
        $messageId = (int) ($_POST['message_id'] ?? 0);
        $status = $_POST['status'] ?? 'new';
        $allowedStatuses = ['new', 'in_progress', 'closed'];

        if (in_array($status, $allowedStatuses, true)) {
            $stmt = db()->prepare('UPDATE messages SET status = ? WHERE id = ?');
            $stmt->execute([$status, $messageId]);

            $_SESSION['flash'] = [
                'type' => 'success',
                'text' => 'Статус обращения изменён.'
            ];

            header('Location: account.php#messages');
            exit;
        }
    }

    if ($action === 'delete_user' && is_role('admin')) {
        $userId = (int) ($_POST['user_id'] ?? 0);

        if ($userId !== (int) $user['id']) {
            $stmt = db()->prepare("DELETE FROM users WHERE id = ? AND role <> 'admin'");
            $stmt->execute([$userId]);

            $_SESSION['flash'] = [
                'type' => 'success',
                'text' => 'Пользователь удалён.'
            ];

            header('Location: account.php#users');
            exit;
        }
    }
}

$users = [];
$messages = [];

if (is_role('admin', 'staff')) {
    $users = db()->query('SELECT id, username, email, full_name, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
    $messages = db()->query('SELECT * FROM messages ORDER BY created_at DESC')->fetchAll();
}

$roleNames = [
    'admin' => 'Администратор',
    'staff' => 'Сотрудник',
    'user' => 'Пользователь'
];

$statusNames = [
    'new' => 'Новое',
    'in_progress' => 'В работе',
    'closed' => 'Закрыто'
];

$newMessages = 0;
foreach ($messages as $message) {
    if ($message['status'] === 'new') {
        $newMessages++;
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-header account-header">
    <div class="container account-header-row">
        <div>
            <h1>Личный кабинет</h1>
            <p>Данные пользователя и управление разделами сайта.</p>
        </div>
        <a class="btn btn-secondary" href="logout.php">Выйти</a>
    </div>
</section>

<section class="section account-page">
    <div class="container">
        <div class="card profile-card">
            <div>
                <span class="muted">Текущая учётная запись</span>
                <h2><?= e($user['full_name']) ?></h2>
                <p>@<?= e($user['username']) ?> · <?= e($user['email']) ?></p>
            </div>
            <span class="role-badge role-<?= e($user['role']) ?>">
                <?= e($roleNames[$user['role']] ?? $user['role']) ?>
            </span>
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

        <?php if (is_role('user')): ?>
            <section class="account-block">
                <div class="section-heading simple-heading">
                    <div>
                        <h2>Доступные действия</h2>
                        <p>Через личный кабинет можно перейти к форме обращения и контактной информации.</p>
                    </div>
                </div>

                <div class="grid grid-2">
                    <article class="card action-card">
                        <h3>Электронное обращение</h3>
                        <p>Отправьте вопрос или сообщение сотрудникам департамента.</p>
                        <a class="btn btn-primary" href="contacts.php#message">Создать обращение</a>
                    </article>

                    <article class="card action-card">
                        <h3>Контактная информация</h3>
                        <p>Посмотрите адрес, телефон и режим работы департамента.</p>
                        <a class="btn btn-outline" href="contacts.php">Открыть контакты</a>
                    </article>
                </div>
            </section>
        <?php endif; ?>

        <?php if (is_role('admin', 'staff')): ?>
            <section class="account-block">
                <div class="grid grid-3 dashboard-stats">
                    <article class="card stat-card">
                        <span>Пользователей</span>
                        <strong><?= count($users) ?></strong>
                    </article>
                    <article class="card stat-card">
                        <span>Обращений</span>
                        <strong><?= count($messages) ?></strong>
                    </article>
                    <article class="card stat-card">
                        <span>Новых обращений</span>
                        <strong><?= $newMessages ?></strong>
                    </article>
                </div>
            </section>

            <section id="messages" class="account-block">
                <div class="section-heading simple-heading">
                    <div>
                        <h2>Обращения граждан</h2>
                        <p>Сообщения, отправленные через форму обратной связи.</p>
                    </div>
                </div>

                <div class="card table-card">
                    <?php if (!$messages): ?>
                        <div class="empty">Обращений пока нет.</div>
                    <?php else: ?>
                        <div class="table-wrap">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Дата</th>
                                        <th>Отправитель</th>
                                        <th>Сообщение</th>
                                        <th>Статус</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($messages as $item): ?>
                                        <tr>
                                            <td class="nowrap"><?= e(format_date($item['created_at'])) ?></td>
                                            <td>
                                                <strong><?= e($item['name']) ?></strong><br>
                                                <a href="mailto:<?= e($item['email']) ?>"><?= e($item['email']) ?></a>
                                            </td>
                                            <td class="message-cell">
                                                <strong><?= e($item['subject']) ?></strong>
                                                <p><?= nl2br(e($item['message'])) ?></p>
                                            </td>
                                            <td>
                                                <form method="post">
                                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                                    <input type="hidden" name="action" value="message_status">
                                                    <input type="hidden" name="message_id" value="<?= (int) $item['id'] ?>">
                                                    <select class="status-select" name="status" onchange="this.form.submit()" aria-label="Статус обращения">
                                                        <?php foreach ($statusNames as $value => $label): ?>
                                                            <option value="<?= e($value) ?>" <?= $item['status'] === $value ? 'selected' : '' ?>>
                                                                <?= e($label) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <section id="users" class="account-block">
                <div class="section-heading simple-heading">
                    <div>
                        <h2>Пользователи</h2>
                        <p>Создание учётных записей и просмотр назначенных ролей.</p>
                    </div>
                </div>

                <div class="user-grid">
                    <form class="card create-user-form" method="post" autocomplete="off">
                        <h3>Новая учётная запись</h3>
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="create_user">

                        <div class="field">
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

                        <div class="field">
                            <label for="password">Пароль</label>
                            <input id="password" name="password" type="password" minlength="8" required>
                        </div>

                        <?php if (is_role('admin')): ?>
                            <div class="field">
                                <label for="role">Роль</label>
                                <select id="role" name="role">
                                    <option value="user">Пользователь</option>
                                    <option value="staff">Сотрудник</option>
                                </select>
                            </div>
                        <?php else: ?>
                            <input type="hidden" name="role" value="user">
                        <?php endif; ?>

                        <button class="btn btn-primary" type="submit">Создать пользователя</button>
                    </form>

                    <div class="card table-card users-card">
                        <div class="table-title">
                            <h3>Список пользователей</h3>
                            <span>Всего: <?= count($users) ?></span>
                        </div>

                        <div class="table-wrap">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ФИО и контакты</th>
                                        <th>Роль</th>
                                        <?php if (is_role('admin')): ?>
                                            <th>Действие</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $item): ?>
                                        <tr>
                                            <td>
                                                <strong><?= e($item['full_name']) ?></strong><br>
                                                <span class="muted">@<?= e($item['username']) ?></span><br>
                                                <a href="mailto:<?= e($item['email']) ?>"><?= e($item['email']) ?></a>
                                            </td>
                                            <td>
                                                <span class="role-badge role-<?= e($item['role']) ?>">
                                                    <?= e($roleNames[$item['role']] ?? $item['role']) ?>
                                                </span>
                                            </td>
                                            <?php if (is_role('admin')): ?>
                                                <td>
                                                    <?php if ($item['role'] !== 'admin'): ?>
                                                        <form method="post">
                                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                                            <input type="hidden" name="action" value="delete_user">
                                                            <input type="hidden" name="user_id" value="<?= (int) $item['id'] ?>">
                                                            <button class="btn-small btn-delete" type="submit" data-confirm="Удалить пользователя <?= e($item['username']) ?>?">
                                                                Удалить
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <span class="muted">Недоступно</span>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
