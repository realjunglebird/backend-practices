<?php
declare(strict_types=1);

namespace App\Application\Port;

interface FixtureGenerator
{
    public function generateOrders(int $count): int;
}
