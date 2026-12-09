<?php
require_once 'db.php';
require_once 'includes/DBSessionHandler.php';
require_once 'includes/translations.php';

// 1. Подключаем кастомное хранение сессий в БД
$handler = new DBSessionHandler($conn);
session_set_save_handler($handler, true);
session_start();

// Для практики считаем, что авторизован пользователь с ID 1
$current_user_id = 1;
$current_user_name = 'Иван Иванов';

// 2. Загрузка/обновление настроек из БД
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    $new_theme = $_POST['theme'] ?? 'light';
    $new_lang = $_POST['language'] ?? 'ru';

    $stmt = $conn->prepare("INSERT INTO user_preferences (user_id, theme, language) VALUES (?, ?, ?)
                            ON DUPLICATE KEY UPDATE theme = VALUES(theme), language = VALUES(language)");
    $stmt->bind_param("iss", $current_user_id, $new_theme, $new_lang);
    $stmt->execute();
}

// Получаем текущие настройки
$prefs = ['theme' => 'light', 'language' => 'ru'];
$stmt = $conn->prepare("SELECT theme, language FROM user_preferences WHERE user_id = ?");
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $prefs = $row;
}

// Сохраняем настройки в сессию
$_SESSION['user_theme'] = $prefs['theme'];
$_SESSION['user_lang'] = $prefs['language'];

$lang = $_SESSION['user_lang'];
$t = $translations[$lang] ?? $translations['ru'];
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <title><?= $t['welcome'] ?> - <?= $current_user_name ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="theme-<?= $_SESSION['user_theme'] ?>">
    <header>
        <h1><?= $t['welcome'] ?>, <?= htmlspecialchars($current_user_name) ?>!</h1>
        <nav>
            <a href="/"><?= $t['welcome'] ?></a>
            <a href="/upload.php"><?= $t['upload_pdf'] ?></a>
            <a href="/files.php"><?= $t['my_files'] ?></a>
            <a href="/delivery.html">Доставка</a>
            <a href="/contacts.html">Контакты</a>
            <a href="/statistics.pgp">Статистика</a>
        </nav>
    </header>

    <main>
        <section class="card">
            <h2><?= $t['settings'] ?></h2>
            <form method="POST" action="">
                <label><?= $t['theme'] ?>:
                    <select name="theme">
                        <option value="light" <?= $prefs['theme']=='light'?'selected':'' ?>>Светлая</option>
                        <option value="dark" <?= $prefs['theme']=='dark'?'selected':'' ?>>Темная</option>
                    </select>
                </label>
                <label><?= $t['language'] ?>:
                    <select name="language">
                        <option value="ru" <?= $prefs['language']=='ru'?'selected':'' ?>>Русский</option>
                        <option value="en" <?= $prefs['language']=='en'?'selected':'' ?>>English</option>
                    </select>
                </label>
                <button type="submit" name="save_settings"><?= $t['save'] ?></button>
            </form>
        </section>

        <p class="info">Тема: <?= $_SESSION['user_theme'] ?>, Язык: <?= $_SESSION['user_lang'] ?></p>
    </main>
</body>
</html>
