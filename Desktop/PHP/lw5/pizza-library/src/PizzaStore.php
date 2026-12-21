<?php
declare(strict_types=1);

namespace Pizzeria;

use InvalidArgumentException;
use Pizzeria\Pizzas\CheesePizza;
use Pizzeria\Pizzas\PepperoniPizza;
use Pizzeria\Pizzas\VeggiePizza;

class PizzaStore
{
    public function orderPizza(string $type): Pizza
    {
        $pizza = $this->createPizza($type);
        $pizza->prepare();
        $pizza->cut();

        return $pizza;
    }

    public function createPizza(string $type): Pizza
    {
        return match ($type) {
            'cheese' => new CheesePizza(),
            'pepperoni' => new PepperoniPizza(),
            'veggie' => new VeggiePizza(),
            default => throw new InvalidArgumentException('Неизвестный тип пиццы: ' . $type),
        };
    }
}