<?php use App\Presentation\View\ViewRenderer as V; ?>
<section class="card">
    <?php if ($documents === []): ?>
        <p><?= V::e($t['no_files']) ?></p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th><?= V::e($t['file_name']) ?></th><th><?= V::e($t['upload_date']) ?></th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($documents as $document): ?>
                <tr>
                    <td><?= V::e($document->originalName) ?></td>
                    <td><?= V::e($document->formattedDate()) ?></td>
                    <td><a class="btn" href="download.php?id=<?= V::e($document->id) ?>"><?= V::e($t['download']) ?></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
