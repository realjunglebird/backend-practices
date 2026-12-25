<?php
declare(strict_types=1);

namespace App\Infrastructure\Database;

use App\Domain\Model\User;
use App\Domain\Repository\UserRepository;

final class MysqliUserRepository implements UserRepository
{
    public function __construct(private \mysqli $db) {}

    public function all(): array
    {
        $result = $this->db->query('SELECT id, name, email FROM users ORDER BY id');
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = new User((int)$row['id'], $row['name'], $row['email']);
        }

        return $users;
    }

    public function find(int $id): ?User
    {
        $stmt = $this->db->prepare('SELECT id, name, email FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ? new User((int)$row['id'], $row['name'], $row['email']) : null;
    }
}
