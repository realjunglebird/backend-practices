<?php
declare(strict_types=1);

namespace App\Infrastructure\Database;

final class Connection
{
    public static function create(): \mysqli
    {
        $db = new \mysqli(
            getenv('DB_HOST') ?: 'db',
            getenv('DB_USER') ?: 'user',
            getenv('DB_PASSWORD') ?: 'password',
            getenv('DB_NAME') ?: 'appDB'
        );
        $db->set_charset('utf8mb4');

        return $db;
    }
}
