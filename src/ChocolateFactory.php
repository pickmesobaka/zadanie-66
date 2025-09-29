<?php

declare(strict_types=1);

namespace ChocolateFactory;

use ChocolateFactory\Snacks\ChocolateBar;
use ChocolateFactory\Snacks\ChocolateCandy;
use ChocolateFactory\Snacks\ChocolateCake;

class ChocolateFactory
{
    public function orderSnack(string $type): Snack
    {
        $snack = $this->createSnack($type);
        
        $snack->prepare();
        $snack->cut();
        
        return $snack;
    }

    protected function createSnack(string $type): Snack
    {
        return match ($type) {
            'bar' => new ChocolateBar(),
            'candy' => new ChocolateCandy(),
            'cake' => new ChocolateCake(),
            default => throw new \InvalidArgumentException("Неизвестный тип снэка: {$type}"),
        };
    }
}