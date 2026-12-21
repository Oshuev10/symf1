<?php
declare(strict_types=1);

namespace Pizzeria\Stores;

use InvalidArgumentException;
use Pizzeria\Pizza;
use Pizzeria\PizzaStore;
use Pizzeria\Pizzas\CheesePizza;
use Pizzeria\Pizzas\PepperoniPizza;

class NyPizzaStore extends PizzaStore
{
    /**
     * В этом филиале меню уже: вегетарианской пиццы нет.
     */
    public function createPizza(string $type): Pizza
    {
        return match ($type) {
            'cheese' => new CheesePizza(),
            'pepperoni' => new PepperoniPizza(),
            default => throw new InvalidArgumentException('В этом магазине нет пиццы типа: ' . $type),
        };
    }
}