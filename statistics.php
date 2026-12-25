<?php
declare(strict_types=1);
$kernel = require __DIR__ . '/bootstrap.php';
$kernel->handle('statistics')->send();
