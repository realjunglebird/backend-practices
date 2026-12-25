<?php
declare(strict_types=1);

namespace App\Domain\Enum;

enum Language: string
{
    case Ru = 'ru';
    case En = 'en';

    public static function fromOrDefault(?string $value): self
    {
        return self::tryFrom((string)$value) ?? self::Ru;
    }
}
