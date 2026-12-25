<?php
declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Model\Preferences;

interface PreferencesRepository
{
    public function forUser(int $userId): Preferences;
    public function save(Preferences $preferences): void;
}
