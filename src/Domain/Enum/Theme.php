<?php
declare(strict_types=1);

namespace App\Domain\Enum;

enum Theme: string
{
    case Light = 'light';
    case Dark = 'dark';
    case Colorblind = 'colorblind';

    public static function fromOrDefault(?string $value): self
    {
        return self::tryFrom((string)$value) ?? self::Light;
    }
}
