<?php
declare(strict_types=1);

namespace App\Application\Port;

interface ChartRenderer
{
    /** @param array<int,array{0:string,1:int|float}> $rows */
    public function render(array $rows, string $title, string $type, string $targetPath): string;
}
