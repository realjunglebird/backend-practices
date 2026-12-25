<?php
declare(strict_types=1);

namespace App\Application\UseCase;

use App\Application\Port\FileStorage;
use App\Domain\Repository\DocumentRepository;

final class UploadDocument
{
    public function __construct(
        private FileStorage $storage,
        private DocumentRepository $documents
    ) {}

    public function execute(int $userId, array $file): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return 'Ошибка: файл не был загружен.';
        }
        if (!$this->storage->isPdf($file['tmp_name'])) {
            return 'Ошибка: Разрешена загрузка только PDF файлов!';
        }
        $stored = $this->storage->storePdf($file['tmp_name']);
        $this->documents->add($userId, basename($file['name']), $stored);

        return 'Файл успешно загружен!';
    }
}
