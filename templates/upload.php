<?php use App\Presentation\View\ViewRenderer as V; ?>
<section class="card">
    <?php if ($message !== ''): ?>
        <p style="font-weight:bold;"><?= V::e($message) ?></p>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="pdf_file" accept="application/pdf" required>
        <button type="submit"><?= V::e($t['upload_pdf']) ?></button>
    </form>
</section>
