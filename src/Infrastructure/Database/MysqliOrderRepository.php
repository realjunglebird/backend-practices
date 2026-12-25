<?php
declare(strict_types=1);

namespace App\Infrastructure\Database;

use App\Domain\Model\Order;
use App\Domain\Repository\OrderRepository;

final class MysqliOrderRepository implements OrderRepository
{
    public function __construct(private \mysqli $db) {}

    public function all(): array
    {
        $sql = 'SELECT o.id, u.name AS user_name, o.product_name, o.amount, o.quantity, o.status, o.created_at
                FROM orders o JOIN users u ON u.id = o.user_id
                ORDER BY o.created_at DESC';
        $result = $this->db->query($sql);
        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = new Order(
                (int)$row['id'],
                $row['user_name'],
                $row['product_name'],
                (float)$row['amount'],
                (int)$row['quantity'],
                $row['status'],
                new \DateTimeImmutable($row['created_at'])
            );
        }

        return $orders;
    }

    public function count(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) AS c FROM orders')->fetch_assoc()['c'];
    }

    public function salesByMonth(): array
    {
        $result = $this->db->query(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS m, SUM(amount) AS total FROM orders GROUP BY m"
        );
        $out = [];
        while ($row = $result->fetch_assoc()) {
            $out[$row['m']] = (float)$row['total'];
        }

        return $out;
    }

    public function countByStatus(): array
    {
        $result = $this->db->query('SELECT status, COUNT(*) AS c FROM orders GROUP BY status');
        $out = [];
        while ($row = $result->fetch_assoc()) {
            $out[$row['status']] = (int)$row['c'];
        }

        return $out;
    }

    public function topProducts(int $limit): array
    {
        $stmt = $this->db->prepare(
            'SELECT product_name, SUM(quantity) AS total_qty
             FROM orders GROUP BY product_name ORDER BY total_qty DESC LIMIT ?'
        );
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $out = [];
        while ($row = $result->fetch_assoc()) {
            $out[] = [$row['product_name'], (int)$row['total_qty']];
        }

        return $out;
    }
}
