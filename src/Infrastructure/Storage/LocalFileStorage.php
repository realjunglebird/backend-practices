<?php
declare(strict_types=1);

namespace App\Infrastructure\Storage;

use App\Application\Port\FileStorage;

final class LocalFileStorage implements FileStorage
{
    public function __construct(private string $directory)
    {
        if (!is_dir($this->directory) && !mkdir($this->directory, 0775, true) && !is_dir($this->directory)) {
            throw new \RuntimeException('Не удалось создать каталог загрузок.');
        }
    }

    public function isPdf(string $tmpPath): bool
    {
        return (new \finfo(FILEINFO_MIME_TYPE))->file($tmpPath) === 'application/pdf';
    }

    public function storePdf(string $tmpPath): string
    {
        $stored = uniqid('pdf_', true) . '.pdf';
        if (!move_uploaded_file($tmpPath, $this->absolutePath($stored))) {
            throw new \RuntimeException('Ошибка при сохранении файла на сервер.');
        }

        return $stored;
    }

    public function absolutePath(string $storedName): string
    {
        return $this->directory . '/' . basename($storedName);
    }
}
