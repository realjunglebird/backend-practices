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

$files = [];
$stmt = $conn->prepare("SELECT id, original_name, uploaded_at FROM uploaded_files WHERE user_id = ? ORDER BY uploaded_at DESC");
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$result = $stmt->get_result();
while($row = $result->fetch_assoc()) { $files[] = $row; }
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <title><?= $t['my_files'] ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="theme-<?= $_SESSION['user_theme'] ?? 'light' ?>">
    <header>
        <h1><?= $t['my_files'] ?></h1>
        <nav><a href="/"><?= $t['welcome'] ?></a> | <a href="/upload.php"><?= $t['upload_pdf'] ?></a></nav>
    </header>
    <main>
        <section class="card">
            <?php if (empty($files)): ?>
                <p><?= $t['no_files'] ?></p>
            <?php else: ?>
                <table>
                    <thead><tr><th><?= $t['file_name'] ?></th><th><?= $t['upload_date'] ?></th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($files as $file): ?>
                        <tr>
                            <td><?= htmlspecialchars($file['original_name']) ?></td>
                            <td><?= date('d.m.Y H:i', strtotime($file['uploaded_at'])) ?></td>
                            <td><a href="download.php?id=<?= $file['id'] ?>" class="btn"><?= $t['download'] ?></a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
