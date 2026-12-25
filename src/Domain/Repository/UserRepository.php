<?php
declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Model\User;

interface UserRepository
{
    /** @return User[] */
    public function all(): array;
    public function find(int $id): ?User;
}
