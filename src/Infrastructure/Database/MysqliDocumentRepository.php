<?php
declare(strict_types=1);

namespace App\Infrastructure\Database;

use App\Domain\Model\Document;
use App\Domain\Repository\DocumentRepository;

final class MysqliDocumentRepository implements DocumentRepository
{
    public function __construct(private \mysqli $db) {}

    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, user_id, original_name, stored_name, uploaded_at
             FROM uploaded_files WHERE user_id = ? ORDER BY uploaded_at DESC'
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $out = [];
        while ($row = $result->fetch_assoc()) {
            $out[] = $this->map($row);
        }

        return $out;
    }

    public function findForUser(int $id, int $userId): ?Document
    {
        $stmt = $this->db->prepare(
            'SELECT id, user_id, original_name, stored_name, uploaded_at
             FROM uploaded_files WHERE id = ? AND user_id = ?'
        );
        $stmt->bind_param('ii', $id, $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ? $this->map($row) : null;
    }

    public function add(int $userId, string $originalName, string $storedName): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO uploaded_files (user_id, original_name, stored_name) VALUES (?, ?, ?)'
        );
        $stmt->bind_param('iss', $userId, $originalName, $storedName);
        $stmt->execute();

        return (int)$this->db->insert_id;
    }

    private function map(array $row): Document
    {
        return new Document(
            (int)$row['id'],
            (int)$row['user_id'],
            $row['original_name'],
            $row['stored_name'],
            new \DateTimeImmutable($row['uploaded_at'])
        );
    }
}
