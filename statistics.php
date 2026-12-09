<?php
require_once 'db.php';
require_once 'vendor/autoload.php';
require_once 'includes/DBSessionHandler.php';
require_once 'includes/translations.php';

use App\ChartBuilder;
use App\FixtureGenerator;

$handler = new DBSessionHandler($conn);
session_set_save_handler($handler, true);
session_start();

$lang = $_SESSION['user_lang'] ?? 'ru';
$t = $translations[$lang] ?? $translations['ru'];

// Генерация фикстур (один раз)
if (!file_exists(__DIR__ . '/charts/generated.flag')) {
    $generator = new FixtureGenerator($conn);
    $generator->generateOrders(60);
    file_put_contents(__DIR__ . '/charts/generated.flag', date('Y-m-d H:i:s'));
}

// 1. График: Продажи по месяцам (линейный)
$salesByMonth = [];
$result = $conn->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(amount) as total
    FROM orders
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY month
    ORDER BY month ASC
");
$chart1Data = [];
while ($row = $result->fetch_assoc()) {
    $chart1Data[] = [$row['month'], (float)$row['total']];
}
$chart1 = new ChartBuilder($chart1Data, 'Продажи по месяцам (руб)', 'lines');
$chart1->render(__DIR__ . '/charts/sales_by_month.png');

// 2. График: Количество заказов по статусам (столбчатый)
$ordersByStatus = [];
$result = $conn->query("
    SELECT status, COUNT(*) as count
    FROM orders
    GROUP BY status
");
$chart2Data = [];
while ($row = $result->fetch_assoc()) {
    $chart2Data[] = [$row['status'], (int)$row['count']];
}
$chart2 = new ChartBuilder($chart2Data, 'Заказы по статусам', 'bars');
$chart2->render(__DIR__ . '/charts/orders_by_status.png');

// 3. График: Топ-5 товаров (круговая диаграмма)
$result = $conn->query("
    SELECT product_name, SUM(quantity) as total_qty
    FROM orders
    GROUP BY product_name
    ORDER BY total_qty DESC
    LIMIT 5
");
$chart3Data = [];
while ($row = $result->fetch_assoc()) {
    $chart3Data[] = [$row['product_name'], (int)$row['total_qty']];
}
$chart3 = new ChartBuilder($chart3Data, 'Топ-5 товаров по количеству', 'pie');
$chart3->render(__DIR__ . '/charts/top_products.png');
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <title>Статистика - Маркетплейс</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="theme-<?= $_SESSION['user_theme'] ?? 'light' ?>">
    <header>
        <h1>Статистика маркетплейса</h1>
        <nav>
            <a href="/"><?= $t['welcome'] ?></a>
            <a href="/statistics.php">Статистика</a>
            <a href="/upload.php"><?= $t['upload_pdf'] ?></a>
            <a href="/files.php"><?= $t['my_files'] ?></a>
            <a href="/delivery.html">Доставка</a>
            <a href="/contacts.html">Контакты</a>
        </nav>
    </header>

    <main>
        <section class="card">
            <h2>📈 Продажи по месяцам</h2>
            <img src="/charts/sales_by_month.png" alt="Sales Chart" style="max-width: 100%;">
        </section>

        <section class="card">
            <h2>📊 Заказы по статусам</h2>
            <img src="/charts/orders_by_status.png" alt="Status Chart" style="max-width: 100%;">
        </section>

        <section class="card">
            <h2>🥧 Топ-5 товаров</h2>
            <img src="/charts/top_products.png" alt="Products Chart" style="max-width: 100%;">
        </section>
    </main>
</body>
</html>
