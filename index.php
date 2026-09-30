<?php
// Подключаем скрипт с настройками БД (используем mysqli)
require_once 'db.php';

// Получаем список пользователей
$users = [];
$result_users = $conn->query("SELECT id, name, email FROM users");
if ($result_users && $result_users->num_rows > 0) {
    while($row = $result_users->fetch_assoc()) {
        $users[] = $row;
    }
}

// Получаем список заказов с именами пользователей (JOIN)
$orders = [];
$sql_orders = "SELECT o.id, u.name as user_name, o.product_name, o.amount, o.created_at
               FROM orders o
               JOIN users u ON o.user_id = u.id
               ORDER BY o.created_at DESC";
$result_orders = $conn->query($sql_orders);
if ($result_orders && $result_orders->num_rows > 0) {
    while($row = $result_orders->fetch_assoc()) {
        $orders[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Маркетплейс - Главная</title>
    <!-- Подключаем наш CSS -->
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <header>
        <h1>Добро пожаловать в Маркетплейс!</h1>
        <nav>
            <a href="/">Главная</a>
            <a href="/delivery.html">Доставка</a>
            <a href="/contacts.html">Контакты</a>
        </nav>
    </header>

    <main>
        <section class="card">
            <h2>Наши покупатели (Динамические данные из MySQL)</h2>
            <table>
                <thead>
                    <tr><th>ID</th><th>Имя</th><th>Email</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td><?= htmlspecialchars($user['name']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section class="card">
            <h2>Последние заказы</h2>
            <table>
                <thead>
                    <tr><th>№ Заказа</th><th>Покупатель</th><th>Товар</th><th>Сумма</th><th>Дата</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= htmlspecialchars($order['user_name']) ?></td>
                            <td><?= htmlspecialchars($order['product_name']) ?></td>
                            <td><?= number_format($order['amount'], 2, ',', ' ') ?> ₽</td>
                            <td><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <p class="info">✅ Эта страница успешно обработана стеком: Nginx -> Apache -> PHP -> MySQL</p>
    </main>
</body>
</html>
