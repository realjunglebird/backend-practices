<?php
declare(strict_types=1);

namespace App\Application\UseCase;

use App\Domain\Repository\DocumentRepository;

final class GetDocuments
{
    public function __construct(private DocumentRepository $documents) {}

    public function execute(int $userId): array
    {
        return $this->documents->forUser($userId);
    }
}
