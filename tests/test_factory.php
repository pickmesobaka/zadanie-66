<?php

require_once __DIR__ . '/../vendor/autoload.php';

use ChocolateFactory\ChocolateFactory;
use ChocolateFactory\Factories\PremiumChocolateFactory;

echo "=== Тестирование базовой фабрики ===" . PHP_EOL . PHP_EOL;

$factory = new ChocolateFactory();

// Тестируем создание разных снэков
echo "1. Создание шоколадного батончика:" . PHP_EOL;
$bar = $factory->orderSnack('bar');
echo PHP_EOL;

echo "2. Создание шоколадной конфеты:" . PHP_EOL;
$candy = $factory->orderSnack('candy');
echo PHP_EOL;

echo "3. Создание шоколадного торта:" . PHP_EOL;
$cake = $factory->orderSnack('cake');
echo PHP_EOL;

echo "=== Тестирование премиум фабрики ===" . PHP_EOL . PHP_EOL;

$premiumFactory = new PremiumChocolateFactory();

echo "4. Создание премиум батончика:" . PHP_EOL;
$premiumBar = $premiumFactory->orderSnack('premium_bar');
echo PHP_EOL;

echo "5. Создание специального снэка:" . PHP_EOL;
$specialSnack = $premiumFactory->createSpecialSnack();
echo PHP_EOL;

echo "=== Тестирование завершено ===" . PHP_EOL;