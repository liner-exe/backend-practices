<?php

use App\Infrastructure\OrderFixtures;

require dirname(__DIR__) . '/vendor/autoload.php';

$count = filter_var($argv[1] ?? 60, FILTER_VALIDATE_INT, ['options' => ['min_range' => 50]]);
if ($count === false) {
    fwrite(STDERR, "Укажите количество заказов от 50.\n");
    exit(1);
}
(new OrderFixtures(dirname(__DIR__) . '/data/orders.json'))->generate($count);
echo "Сохранено заказов: {$count}\n";
