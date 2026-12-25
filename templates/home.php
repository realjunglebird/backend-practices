<?php use App\Presentation\View\ViewRenderer as V; ?>
<section class="card">
    <h2><?= V::e($t['settings']) ?></h2>
    <form method="POST" action="">
        <label><?= V::e($t['theme']) ?>:
            <select name="theme">
                <option value="light" <?= $preferences->theme->value === 'light' ? 'selected' : '' ?>>Светлая</option>
                <option value="dark" <?= $preferences->theme->value === 'dark' ? 'selected' : '' ?>>Темная</option>
                <option value="colorblind" <?= $preferences->theme->value === 'colorblind' ? 'selected' : '' ?>>Для дальтоников</option>
            </select>
        </label>
        <label><?= V::e($t['language']) ?>:
            <select name="language">
                <option value="ru" <?= $preferences->language->value === 'ru' ? 'selected' : '' ?>>Русский</option>
                <option value="en" <?= $preferences->language->value === 'en' ? 'selected' : '' ?>>English</option>
            </select>
        </label>
        <button type="submit" name="save_settings" value="1"><?= V::e($t['save']) ?></button>
    </form>
</section>

<section class="card">
    <h2>Наши покупатели</h2>
    <table>
        <thead><tr><th>ID</th><th>Имя</th><th>Email</th></tr></thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= V::e($user->id) ?></td>
                <td><?= V::e($user->name) ?></td>
                <td><?= V::e($user->email) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="card">
    <h2>Последние заказы</h2>
    <table>
        <thead><tr><th>№</th><th>Покупатель</th><th>Товар</th><th>Сумма</th><th>Дата</th></tr></thead>
        <tbody>
        <?php foreach (array_slice($orders, 0, 10) as $order): ?>
            <tr>
                <td>#<?= V::e($order->id) ?></td>
                <td><?= V::e($order->userName) ?></td>
                <td><?= V::e($order->productName) ?></td>
                <td><?= V::e($order->formattedAmount()) ?></td>
                <td><?= V::e($order->formattedDate()) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<p class="info">
    ✅ Сессии хранятся в MySQL. Тема: <?= V::e($preferences->theme->value) ?>,
    язык: <?= V::e($preferences->language->value) ?>
</p>
