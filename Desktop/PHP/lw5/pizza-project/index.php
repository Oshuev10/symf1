<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Pizzeria\PizzaStore;
use Pizzeria\Stores\NyPizzaStore;

echo '=== Обычный магазин ===' . PHP_EOL;
$store = new PizzaStore();
$store->orderPizza('cheese');
echo PHP_EOL;
$store->orderPizza('pepperoni');
echo PHP_EOL;
$store->orderPizza('veggie');

echo PHP_EOL . '=== Нью-Йоркский филиал ===' . PHP_EOL;
$nyStore = new NyPizzaStore();
$nyStore->orderPizza('pepperoni');
echo PHP_EOL;

echo '=== Ошибка: в филиале нет вегетарианской пиццы ===' . PHP_EOL;
try {
    $nyStore->orderPizza('veggie');
} catch (InvalidArgumentException $e) {
    echo 'Ошибка: ' . $e->getMessage() . PHP_EOL;
}