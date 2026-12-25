<?php
declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Model\Document;

interface DocumentRepository
{
    /** @return Document[] */
    public function forUser(int $userId): array;
    public function findForUser(int $id, int $userId): ?Document;
    public function add(int $userId, string $originalName, string $storedName): int;
}
