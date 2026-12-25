<?php
declare(strict_types=1);

namespace App\Application\UseCase;

use App\Domain\Enum\Language;
use App\Domain\Enum\Theme;
use App\Domain\Model\Preferences;
use App\Domain\Repository\PreferencesRepository;

final class UpdatePreferences
{
    public function __construct(private PreferencesRepository $preferences) {}

    public function execute(int $userId, ?string $theme, ?string $language): void
    {
        $this->preferences->save(new Preferences(
            $userId,
            Theme::fromOrDefault($theme),
            Language::fromOrDefault($language)
        ));
    }
}
