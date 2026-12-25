<?php
declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Model\Order;

interface OrderRepository
{
    /** @return Order[] */
    public function all(): array;
    public function count(): int;
    /** @return array<string,float> ключ 'YYYY-MM' */
    public function salesByMonth(): array;
    /** @return array<string,int> ключ — статус */
    public function countByStatus(): array;
    /** @return array<int,array{0:string,1:int}> */
    public function topProducts(int $limit): array;
}
