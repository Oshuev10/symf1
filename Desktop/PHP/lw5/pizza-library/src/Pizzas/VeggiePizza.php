<?php
declare(strict_types=1);

namespace Pizzeria\Pizzas;

use Pizzeria\Pizza;

class VeggiePizza extends Pizza
{
    public function __construct()
    {
        parent::__construct('Вегетарианская', 'песто', ['моцарелла', 'болгарский перец', 'грибы', 'оливки']);
    }
}