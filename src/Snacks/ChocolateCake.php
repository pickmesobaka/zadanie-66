<?php

declare(strict_types=1);

namespace ChocolateFactory\Snacks;

use ChocolateFactory\Snack;

class ChocolateCake extends Snack
{
    public function __construct(string $chocolate = 'белый', array $toppings = ['крем', 'ягоды'])
    {
        parent::__construct('Шоколадный торт', $chocolate, $toppings);
    }

    public function cut(): void
    {
        echo "Шоколадный торт нарезается кубиками" . PHP_EOL;
    }
}