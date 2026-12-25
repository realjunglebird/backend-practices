<?php
declare(strict_types=1);

namespace App\Application\Port;

use App\Domain\Enum\Language;

interface Translator
{
    /** @return array<string,string> */
    public function all(Language $language): array;
}
