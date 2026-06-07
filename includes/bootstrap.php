<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config = require __DIR__ . '/../config.php';

function db()
{
    static $pdo;
    global $config;

    if ($pdo) {
        return $pdo;
    }

    $db = $config['db'];
    $dsn = 'mysql:host=' . $db['host'] .
        ';port=' . $db['port'] .
        ';dbname=' . $db['name'] .
        ';charset=' . $db['charset'];

    try {
        $pdo = new PDO($dsn, $db['user'], $db['pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (PDOException $error) {
        http_response_code(503);
        echo '<!doctype html><html lang="ru"><head><meta charset="utf-8">';
        echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
        echo '<title>Подключение к базе данных</title>';
        echo '<style>body{font-family:Arial,sans-serif;max-width:700px;margin:50px auto;padding:20px;line-height:1.6}a{color:#175c38}</style>';
        echo '</head><body><h1>Нет подключения к базе данных</h1>';
        echo '<p>Запустите MySQL в XAMPP и выполните установку сайта.</p>';
        echo '<p><a href="install.php">Открыть страницу установки</a></p>';
        echo '</body></html>';
        exit;
    }

    return $pdo;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function verify_csrf()
{
    $token = $_POST['csrf'] ?? '';

    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(419);
        exit('Форма устарела. Обновите страницу и повторите действие.');
    }
}

function current_user()
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT id, username, email, full_name, role, created_at FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function is_role(...$roles)
{
    $user = current_user();

    if (!$user) {
        return false;
    }

    return in_array($user['role'], $roles, true);
}

function require_login()
{
    if (!current_user()) {
        $_SESSION['flash'] = [
            'type' => 'warning',
            'text' => 'Войдите в учётную запись.'
        ];
        header('Location: login.php');
        exit;
    }
}

function flash_message()
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $message;
}

function format_date($date)
{
    $months = [
        1 => 'января',
        2 => 'февраля',
        3 => 'марта',
        4 => 'апреля',
        5 => 'мая',
        6 => 'июня',
        7 => 'июля',
        8 => 'августа',
        9 => 'сентября',
        10 => 'октября',
        11 => 'ноября',
        12 => 'декабря'
    ];

    $time = strtotime($date);
    $day = date('j', $time);
    $month = $months[(int) date('n', $time)];
    $year = date('Y', $time);

    return $day . ' ' . $month . ' ' . $year;
}

function active_nav($file)
{
    $current = basename($_SERVER['PHP_SELF'] ?? '');

    if ($current === $file) {
        return ' class="active" aria-current="page"';
    }

    return '';
}
