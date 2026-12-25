<?php use App\Presentation\View\ViewRenderer as V; ?>
<!DOCTYPE html>
<html lang="<?= V::e($lang) ?>">
<head>
    <meta charset="UTF-8">
    <title><?= V::e($title) ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="theme-<?= V::e($theme) ?>">
    <header>
        <h1><?= V::e($heading) ?></h1>
        <nav>
            <a href="/"><?= V::e($t['home']) ?></a>
            <a href="/statistics.php"><?= V::e($t['statistics']) ?></a>
            <a href="/upload.php"><?= V::e($t['upload_pdf']) ?></a>
            <a href="/files.php"><?= V::e($t['my_files']) ?></a>
            <a href="/delivery.html"><?= V::e($t['delivery']) ?></a>
            <a href="/contacts.html"><?= V::e($t['contacts']) ?></a>
        </nav>
    </header>
    <main><?= $content ?></main>
</body>
</html>
