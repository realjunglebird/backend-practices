<?php use App\Presentation\View\ViewRenderer as V; ?>
<?php $headings = ['📈 Продажи по месяцам', '📊 Заказы по статусам', '📉 Топ-5 товаров по количеству']; ?>
<?php foreach ($dto->images as $i => $image): ?>
    <section class="card">
        <h2><?= V::e($headings[$i]) ?></h2>
        <img src="/charts/<?= V::e($image) ?>?v=<?= V::e($dto->cacheBuster) ?>" alt="chart" style="max-width:100%;">
        <?php if ($i === 2): ?>
            <table>
                <thead><tr><th>Товар</th><th>Количество, шт.</th></tr></thead>
                <tbody>
                <?php foreach ($dto->topProducts as $row): ?>
                    <tr><td><?= V::e($row[0]) ?></td><td><?= V::e($row[1]) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
<?php endforeach; ?>

<p class="info">
    ✅ Заказов в БД: <strong><?= V::e($dto->orderCount) ?></strong> (фикстуры Faker)<br>
    ✅ Графики: PHPlot · Водяной знак: GD
</p>
