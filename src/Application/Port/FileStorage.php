<?php
declare(strict_types=1);

namespace App\Application\Port;

interface FileStorage
{
    public function isPdf(string $tmpPath): bool;
    public function storePdf(string $tmpPath): string;
    public function absolutePath(string $storedName): string;
}
