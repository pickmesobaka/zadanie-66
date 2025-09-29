<?php

declare(strict_types=1);

namespace ChocolateFactory\Factories;

use ChocolateFactory\ChocolateFactory;
use ChocolateFactory\Snack;
use ChocolateFactory\Snacks\ChocolateBar;
use ChocolateFactory\Snacks\ChocolateCandy;
use ChocolateFactory\Snacks\ChocolateCake;

class PremiumChocolateFactory extends ChocolateFactory
{
    protected function createSnack(string $type): Snack
    {
        return match ($type) {
            'premium_bar' => new ChocolateBar('бельгийский тёмный', ['морская соль', 'карамель']),
            'premium_candy' => new ChocolateCandy('швейцарский молочный', ['миндаль', 'мёд']),
            'premium_cake' => new ChocolateCake('французский белый', ['золотая пыльца', 'ваниль']),
            default => parent::createSnack($type),
        };
    }

    public function createSpecialSnack(): Snack
    {
        $snack = new ChocolateBar('эксклюзивный шоколад', ['золотая пыльца', 'трюфели']);
        $snack->prepare();
        $snack->cut();
        
        echo "Специальный премиум снэк готов!" . PHP_EOL;
        
        return $snack;
    }
}