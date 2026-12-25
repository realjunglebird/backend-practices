<?php
declare(strict_types=1);

namespace App\Application\UseCase;

use App\Application\Port\FileStorage;
use App\Domain\Exception\DocumentNotFound;
use App\Domain\Repository\DocumentRepository;

final class GetDocumentFile
{
    public function __construct(
        private DocumentRepository $documents,
        private FileStorage $storage
    ) {}

    /** @return array{path:string,name:string} */
    public function execute(int $documentId, int $userId): array
    {
        $document = $this->documents->findForUser($documentId, $userId);
        if ($document === null) {
            throw new DocumentNotFound();
        }
        $path = $this->storage->absolutePath($document->storedName);
        if (!is_file($path)) {
            throw new DocumentNotFound();
        }

        return ['path' => $path, 'name' => $document->originalName];
    }
}
