<?php
declare(strict_types=1);

namespace App\Infrastructure\Database;

use App\Domain\Enum\Language;
use App\Domain\Enum\Theme;
use App\Domain\Model\Preferences;
use App\Domain\Repository\PreferencesRepository;

final class MysqliPreferencesRepository implements PreferencesRepository
{
    public function __construct(private \mysqli $db) {}

    public function forUser(int $userId): Preferences
    {
        $stmt = $this->db->prepare('SELECT theme, language FROM user_preferences WHERE user_id = ?');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return new Preferences(
            $userId,
            Theme::fromOrDefault($row['theme'] ?? null),
            Language::fromOrDefault($row['language'] ?? null)
        );
    }

    public function save(Preferences $preferences): void
    {
        $theme = $preferences->theme->value;
        $language = $preferences->language->value;

        $stmt = $this->db->prepare(
            'INSERT INTO user_preferences (user_id, theme, language) VALUES (?, ?, ?) AS new
             ON DUPLICATE KEY UPDATE theme = new.theme, language = new.language'
        );
        $stmt->bind_param('iss', $preferences->userId, $theme, $language);
        $stmt->execute();
    }
}
