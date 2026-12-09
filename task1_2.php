<?php
declare(strict_types=1);

// Задача 1.2. Товары интернет-магазина (абстрактные классы)

abstract class Product
{
    public function __construct(
        protected string $title,
        protected float $price,
    ) {}

    abstract public function getDeliveryCost(): float;
    abstract public function getCategory(): string;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    // Использует абстрактный метод наследника
    public function getTotalPrice(): float
    {
        return $this->price + $this->getDeliveryCost();
    }
}

class Book extends Product
{
    public function getCategory(): string
    {
        return 'Книги';
    }

    public function getDeliveryCost(): float
    {
        return $this->price >= 1000 ? 0.0 : 300.0;
    }
}

class Appliance extends Product
{
    public function getCategory(): string
    {
        return 'Бытовая техника';
    }

    public function getDeliveryCost(): float
    {
        return max($this->price * 0.05, 500.0); // 5%, но не менее 500
    }
}

class DigitalProduct extends Product
{
    public function getCategory(): string
    {
        return 'Цифровой товар';
    }

    public function getDeliveryCost(): float
    {
        return 0.0;
    }
}

function money(float $v): string
{
    return number_format($v, 2, '.', ' ');
}

/** @param Product[] $products */
function printCart(array $products): void
{
    $sum = 0.0;
    foreach ($products as $p) {
        echo sprintf(
            '%s | %s | цена: %s | доставка: %s | итого: %s',
            $p->getTitle(),
            $p->getCategory(),
            money($p->getPrice()),
            money($p->getDeliveryCost()),
            money($p->getTotalPrice())
        ) . PHP_EOL;
        $sum += $p->getTotalPrice();
    }
    echo 'Общая сумма корзины: ' . money($sum) . ' руб.' . PHP_EOL;
}

// ---- Демонстрация ----
printCart([
    new Book('Мастер и Маргарита', 850),   // дешевле 1000 => доставка 300
    new Appliance('Чайник', 4000),          // 5% = 200 < 500 => доставка 500
    new DigitalProduct('Курс по PHP', 2990),
]);
