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

// --- Генерация фикстур: проверяем РЕАЛЬНОЕ число записей, а не файл-флаг ---
$orderCount = (int)$conn->query("SELECT COUNT(*) AS c FROM orders")->fetch_assoc()['c'];
if ($orderCount < 50) {
    $generator = new FixtureGenerator($conn);
    $generator->generateOrders(60);
    $orderCount = (int)$conn->query("SELECT COUNT(*) AS c FROM orders")->fetch_assoc()['c'];
}

// --- 1. Продажи по месяцам (линейный). Каркас из 6 месяцев, недостающие = 0 ---
$months = [];
$firstOfMonth = strtotime(date('Y-m-01'));
for ($i = 5; $i >= 0; $i--) {
    $months[date('Y-m', strtotime("-$i months", $firstOfMonth))] = 0.0;
}
$res = $conn->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') AS m, SUM(amount) AS total
    FROM orders
    GROUP BY m
");
while ($row = $res->fetch_assoc()) {
    if (array_key_exists($row['m'], $months)) {
        $months[$row['m']] = (float)$row['total'];
    }
}
$chart1Data = [];
foreach ($months as $m => $total) {
    $chart1Data[] = [$m, $total];
}
(new ChartBuilder($chart1Data, 'Продажи по месяцам, руб.', 'lines'))
    ->render(__DIR__ . '/charts/sales_by_month.png');

// --- 2. Заказы по статусам (столбчатый). Все 5 статусов, недостающие = 0 ---
$statuses = ['new' => 0, 'processing' => 0, 'shipped' => 0, 'delivered' => 0, 'cancelled' => 0];
$res = $conn->query("SELECT status, COUNT(*) AS c FROM orders GROUP BY status");
while ($row = $res->fetch_assoc()) {
    if (array_key_exists($row['status'], $statuses)) {
        $statuses[$row['status']] = (int)$row['c'];
    }
}
$chart2Data = [];
foreach ($statuses as $s => $c) {
    $chart2Data[] = [$s, $c];
}
(new ChartBuilder($chart2Data, 'Заказы по статусам, шт.', 'bars'))
    ->render(__DIR__ . '/charts/orders_by_status.png');

// --- 3. Топ-5 товаров по количеству (круговой) ---
$chart3Data = [];
$res = $conn->query("
    SELECT product_name, SUM(quantity) AS total_qty
    FROM orders
    GROUP BY product_name
    ORDER BY total_qty DESC
    LIMIT 5
");
while ($row = $res->fetch_assoc()) {
    $chart3Data[] = [$row['product_name'], (int)$row['total_qty']];
}
(new ChartBuilder($chart3Data, 'Топ-5 товаров по количеству', 'area'))
    ->render(__DIR__ . '/charts/top_products.png');

$v = '?v=' . time(); // сброс кеша картинок в браузере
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
            <img src="/charts/sales_by_month.png<?= $v ?>" alt="Sales" style="max-width:100%;">
        </section>

        <section class="card">
            <h2>📊 Заказы по статусам</h2>
            <img src="/charts/orders_by_status.png<?= $v ?>" alt="Statuses" style="max-width:100%;">
        </section>

        <section class="card">
            <h2>📉 Топ-5 товаров по количеству</h2>
            <img src="/charts/top_products.png<?= $v ?>" alt="Products" style="max-width:100%;">
            <table>
                <thead><tr><th>Товар</th><th>Количество, шт.</th></tr></thead>
                <tbody>
                <?php foreach ($chart3Data as $r): ?>
                    <tr><td><?= htmlspecialchars($r[0]) ?></td><td><?= $r[1] ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <p class="info">
            ✅ Заказов в БД: <strong><?= $orderCount ?></strong> (фикстуры Faker)<br>
            ✅ Графики: PHPlot · Водяной знак: GD
        </p>
    </main>
</body>
</html>
