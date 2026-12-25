<?php
declare(strict_types=1);

namespace App\Application\Dto;

final class StatisticsView
{
    /**
     * @param array<int,array{0:string,1:int}> $topProducts
     * @param array<int,string> $images
     */
    public function __construct(
        public readonly int $orderCount,
        public readonly array $topProducts,
        public readonly array $images,
        public readonly int $cacheBuster
    ) {}
}
