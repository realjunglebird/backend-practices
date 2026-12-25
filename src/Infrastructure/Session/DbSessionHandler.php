<?php
declare(strict_types=1);

namespace App\Infrastructure\Session;

final class DbSessionHandler implements \SessionHandlerInterface
{
    public function __construct(private \mysqli $db) {}

    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }

    public function read(string $id): string|false
    {
        $stmt = $this->db->prepare('SELECT data FROM sessions WHERE id = ?');
        $stmt->bind_param('s', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row['data'] ?? '';
    }

    public function write(string $id, string $data): bool
    {
        $time = time();
        $stmt = $this->db->prepare('REPLACE INTO sessions (id, data, last_accessed) VALUES (?, ?, ?)');
        $stmt->bind_param('ssi', $id, $data, $time);

        return $stmt->execute();
    }

    public function destroy(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM sessions WHERE id = ?');
        $stmt->bind_param('s', $id);

        return $stmt->execute();
    }

    public function gc(int $max_lifetime): int|false
    {
        $old = time() - $max_lifetime;
        $stmt = $this->db->prepare('DELETE FROM sessions WHERE last_accessed < ?');
        $stmt->bind_param('i', $old);
        $stmt->execute();

        return $stmt->affected_rows;
    }
}
