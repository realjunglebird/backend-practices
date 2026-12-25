<?php
declare(strict_types=1);

namespace App\Domain\Model;

final class Document
{
    public function __construct(
        public readonly int $id,
        public readonly int $userId,
        public readonly string $originalName,
        public readonly string $storedName,
        public readonly \DateTimeImmutable $uploadedAt
    ) {}

    public function formattedDate(): string
    {
        return $this->uploadedAt->format('d.m.Y H:i');
    }
}
