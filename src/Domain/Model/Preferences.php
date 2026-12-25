<?php
declare(strict_types=1);

namespace App\Domain\Model;

use App\Domain\Enum\Language;
use App\Domain\Enum\Theme;

final class Preferences
{
    public function __construct(
        public readonly int $userId,
        public readonly Theme $theme,
        public readonly Language $language
    ) {}
}
