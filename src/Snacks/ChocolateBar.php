<?php

declare(strict_types=1);

namespace ChocolateFactory\Snacks;

use ChocolateFactory\Snack;

class ChocolateBar extends Snack
{
    public function __construct(string $chocolate = 'молочный', array $toppings = [])
    {
        parent::__construct('Шоколадный батончик', $chocolate, $toppings);
    }

    public function cut(): void
    {
        echo "Шоколадный батончик нарезается плитками" . PHP_EOL;
    }
}