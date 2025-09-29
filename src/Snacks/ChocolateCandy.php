<?php

declare(strict_types=1);

namespace ChocolateFactory\Snacks;

use ChocolateFactory\Snack;

class ChocolateCandy extends Snack
{
    public function __construct(string $chocolate = 'тёмный', array $toppings = ['орехи'])
    {
        parent::__construct('Шоколадная конфета', $chocolate, $toppings);
    }

    public function cut(): void
    {
        echo "Шоколадная конфета формируется кусочками" . PHP_EOL;
    }
}