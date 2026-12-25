<?php
declare(strict_types=1);

namespace App\Domain\Model;

final class Order
{
    public function __construct(
        public readonly int $id,
        public readonly string $userName,
        public readonly string $productName,
        public readonly float $amount,
        public readonly int $quantity,
        public readonly string $status,
        public readonly \DateTimeImmutable $createdAt
    ) {}

    public function formattedAmount(): string
    {
        return number_format($this->amount, 2, ',', ' ') . ' ₽';
    }

    public function formattedDate(): string
    {
        return $this->createdAt->format('d.m.Y H:i');
    }
}
