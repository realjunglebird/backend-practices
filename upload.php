<?php
require_once 'db.php';
require_once 'includes/DBSessionHandler.php';
require_once 'includes/translations.php';

$handler = new DBSessionHandler($conn);
session_set_save_handler($handler, true);
session_start();

$current_user_id = 1;
$lang = $_SESSION['user_lang'] ?? 'ru';
$t = $translations[$lang] ?? $translations['ru'];

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pdf_file'])) {
    $file = $_FILES['pdf_file'];
    // Проверка: только PDF
    if ($file['type'] === 'application/pdf' && $file['error'] === 0) {
        $original_name = basename($file['name']);
        $stored_name = uniqid('pdf_') . '.pdf';
        $target_path = __DIR__ . '/uploads/' . $stored_name;

        if (move_uploaded_file($file['tmp_name'], $target_path)) {
            $stmt = $conn->prepare("INSERT INTO uploaded_files (user_id, original_name, stored_name) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $current_user_id, $original_name, $stored_name);
            $stmt->execute();
            $message = "Файл успешно загружен!";
        } else {
            $message = "Ошибка при сохранении файла на сервер.";
        }
    } else {
        $message = "Ошибка: Разрешена загрузка только PDF файлов!";
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <title><?= $t['upload_pdf'] ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="theme-<?= $_SESSION['user_theme'] ?? 'light' ?>">
    <header>
        <h1><?= $t['upload_pdf'] ?></h1>
        <nav><a href="/"><?= $t['welcome'] ?></a> | <a href="/files.php"><?= $t['my_files'] ?></a></nav>
    </header>
    <main>
        <section class="card">
            <?php if ($message) echo "<p style='color: green; font-weight: bold;'>$message</p>"; ?>
            <form method="POST" enctype="multipart/form-data">
                <input type="file" name="pdf_file" accept="application/pdf" required>
                <button type="submit"><?= $t['upload_pdf'] ?></button>
            </form>
        </section>
    </main>
</body>
</html>
