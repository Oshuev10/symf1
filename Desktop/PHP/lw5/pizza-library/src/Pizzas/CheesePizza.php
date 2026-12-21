<?php
declare(strict_types=1);

namespace Pizzeria\Pizzas;

use Pizzeria\Pizza;

class CheesePizza extends Pizza
{
    public function __construct()
    {
        parent::__construct('Сырная', 'томатный', ['моцарелла']);
    }
}