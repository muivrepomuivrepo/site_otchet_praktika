<?php
$configPath = __DIR__ . '/config.php';
$config = require $configPath;
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = trim($_POST['host'] ?? '127.0.0.1');
    $port = trim($_POST['port'] ?? '3306');
    $name = preg_replace('/[^a-zA-Z0-9_]/', '', $_POST['name'] ?? 'forest_department');
    $user = trim($_POST['user'] ?? 'root');
    $pass = $_POST['pass'] ?? '';

    try {
        $server = new PDO(
            'mysql:host=' . $host . ';port=' . $port . ';charset=utf8mb4',
            $user,
            $pass
        );
        $server->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $server->exec("CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        $pdo = new PDO(
            'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $name . ';charset=utf8mb4',
            $user,
            $pass
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = file_get_contents(__DIR__ . '/database.sql');
        $pdo->exec($sql);

        $config['db']['host'] = $host;
        $config['db']['port'] = $port;
        $config['db']['name'] = $name;
        $config['db']['user'] = $user;
        $config['db']['pass'] = $pass;

        $content = "<?php\n\nreturn " . var_export($config, true) . ";\n";

        if (file_put_contents($configPath, $content) === false) {
            throw new Exception('Не удалось сохранить параметры подключения в config.php.');
        }

        $message = 'База данных создана. Сайт готов к работе.';
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Установка сайта</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; background: #eef4ef; color: #17231b; font-family: Arial, sans-serif; }
        .wrap { max-width: 720px; margin: 20px auto; padding: 28px; border-radius: 14px; background: #fff; box-shadow: 0 10px 28px rgba(24, 60, 36, 0.12); }
        h1 { margin-top: 0; }
        label { display: grid; gap: 6px; margin: 14px 0; font-weight: 700; }
        input { width: 100%; padding: 11px; border: 1px solid #9cac9f; border-radius: 8px; }
        button, .btn { display: inline-block; padding: 11px 17px; border: 0; border-radius: 8px; background: #175c38; color: #fff; font-weight: 700; text-decoration: none; cursor: pointer; }
        .message { padding: 14px; border-radius: 8px; background: #dff3e6; }
        .error { padding: 14px; overflow: auto; border-radius: 8px; background: #ffe1e1; }
        .note { padding: 14px; border-left: 4px solid #d89a28; background: #fff4ce; }
        .accounts { padding: 14px 18px; border-radius: 8px; background: #f1f5f2; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Установка сайта</h1>
    <p class="note">Для стандартной установки XAMPP используются сервер 127.0.0.1, пользователь root и пустой пароль.</p>

    <?php if ($message): ?>
        <p class="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <p><a class="btn" href="index.php">Открыть сайт</a></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error">
            <strong>Ошибка:</strong>
            <pre><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></pre>
        </div>
    <?php endif; ?>

    <form method="post">
        <label>
            Сервер MySQL
            <input name="host" value="127.0.0.1" required>
        </label>

        <label>
            Порт
            <input name="port" value="3306" required>
        </label>

        <label>
            Имя базы данных
            <input name="name" value="forest_department" required>
        </label>

        <label>
            Пользователь
            <input name="user" value="root" required>
        </label>

        <label>
            Пароль
            <input name="pass" type="password">
        </label>

        <button type="submit">Создать базу данных</button>
    </form>

    <h2>Учётные записи</h2>
    <ul class="accounts">
        <li>admin / Admin123!</li>
        <li>employee / Staff123!</li>
        <li>visitor / User123!</li>
    </ul>
</div>
</body>
</html>
