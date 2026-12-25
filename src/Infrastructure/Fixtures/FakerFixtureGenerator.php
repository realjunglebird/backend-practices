<?php
declare(strict_types=1);

namespace App\Infrastructure\Fixtures;

use App\Application\Port\FixtureGenerator;
use Faker\Factory;

final class FakerFixtureGenerator implements FixtureGenerator
{
    private const PRODUCTS = ['Ноутбук', 'Смартфон', 'Планшет', 'Наушники', 'Монитор',
                              'Клавиатура', 'Мышь', 'Веб-камера', 'Колонки', 'Роутер'];
    private const STATUSES = ['new', 'processing', 'shipped', 'delivered', 'cancelled'];

    public function __construct(private \mysqli $db) {}

    public function generateOrders(int $count): int
    {
        $faker = Factory::create('ru_RU');
        $stmt = $this->db->prepare(
            'INSERT INTO orders (user_id, product_name, amount, quantity, status, created_at)
             VALUES (?, ?, ?, ?, ?, ?)'
        );

        for ($i = 0; $i < $count; $i++) {
            $userId   = $faker->numberBetween(1, 2);
            $product  = $faker->randomElement(self::PRODUCTS);
            $amount   = $faker->numberBetween(500, 150000);
            $quantity = $faker->numberBetween(1, 5);
            $status   = $faker->randomElement(self::STATUSES);
            $date     = $faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d H:i:s');

            $stmt->bind_param('isdiss', $userId, $product, $amount, $quantity, $status, $date);
            $stmt->execute();
        }

        return $count;
    }
}
