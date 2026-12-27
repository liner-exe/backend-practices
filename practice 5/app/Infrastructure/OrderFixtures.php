<?php

namespace App\Infrastructure;

use Faker\Factory;
use RuntimeException;

final class OrderFixtures
{
    public function __construct(private string $path)
    {
    }

    public function all(): array
    {
        return json_decode(file_get_contents($this->path), true, flags: JSON_THROW_ON_ERROR);
    }

    public function generate(int $count): void
    {
        $faker = Factory::create('ru_RU');
        $faker->seed(524);
        $orders = [];
        for ($id = 1; $id <= $count; $id++) {
            $orders[] = [
                'id' => $id,
                'customer' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'city' => $faker->city(),
                'delivery' => $faker->randomElement(['courier', 'pickup', 'post']),
                'amount' => $faker->numberBetween(450, 18000),
                'orderedAt' => $faker
                    ->dateTimeBetween('2026-01-01', '2026-06-30 23:59:59', 'UTC')
                    ->format('Y-m-d'),
            ];
        }
        $json = json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $temp = tempnam(dirname($this->path), 'orders-');
        if ($temp === false) {
            throw new RuntimeException('Не удалось создать временный файл.');
        }
        try {
            if (file_put_contents($temp, $json . "\n") === false || !rename($temp, $this->path)) {
                throw new RuntimeException('Не удалось сохранить заказы.');
            }
        } finally {
            if (is_file($temp)) {
                unlink($temp);
            }
        }
    }
}
