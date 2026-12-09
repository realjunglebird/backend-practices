<?php
namespace App;

use Faker\Factory as FakerFactory;

class FixtureGenerator {
    private $mysqli;
    private $faker;

    public function __construct($mysqli) {
        $this->mysqli = $mysqli;
        $this->faker = FakerFactory::create('ru_RU');
    }

    /**
     * Генерирует 50+ фикстур заказов с 5+ полями
     */
    public function generateOrders($count = 60) {
        $products = ['Ноутбук', 'Смартфон', 'Планшет', 'Наушники', 'Монитор',
                     'Клавиатура', 'Мышь', 'Веб-камера', 'Колонки', 'Роутер'];

        $stmt = $this->mysqli->prepare(
            "INSERT INTO orders (user_id, product_name, amount, quantity, status, created_at)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        for ($i = 0; $i < $count; $i++) {
            $user_id = $this->faker->numberBetween(1, 2);
            $product = $this->faker->randomElement($products);
            $amount = $this->faker->numberBetween(500, 150000);
            $quantity = $this->faker->numberBetween(1, 5);
            $status = $this->faker->randomElement(['new', 'processing', 'shipped', 'delivered', 'cancelled']);
            $date = $this->faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d H:i:s');

            $stmt->bind_param("isdiss", $user_id, $product, $amount, $quantity, $status, $date);
            $stmt->execute();
        }

        return $count;
    }
}
