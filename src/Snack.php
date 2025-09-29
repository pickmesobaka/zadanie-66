<?php

declare(strict_types=1);

namespace ChocolateFactory;

abstract class Snack
{
    protected string $name;
    protected string $chocolate;
    protected array $toppings;

    public function __construct(string $name, string $chocolate, array $toppings = [])
    {
        $this->name = $name;
        $this->chocolate = $chocolate;
        $this->toppings = $toppings;
    }

    public function prepare(): void
    {
        echo "Началась создание snack-а {$this->name}" . PHP_EOL;
        echo "Добавляется шоколад {$this->chocolate}" . PHP_EOL;
        
        $toppingsList = empty($this->toppings) 
            ? 'нет начинок' 
            : implode(', ', $this->toppings);
            
        echo "Добавлены начинок: {$toppingsList}" . PHP_EOL;
    }

    abstract public function cut(): void;

    public function getName(): string
    {
        return $this->name;
    }

    public function getChocolate(): string
    {
        return $this->chocolate;
    }

    public function getToppings(): array
    {
        return $this->toppings;
    }
}