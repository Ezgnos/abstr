<?php
declare(strict_types=1);

// Задача 1.1. Геометрические фигуры (абстрактные классы)

abstract class Figure
{
    abstract public function area(): float;
    abstract public function perimeter(): float;

    public function info(): string
    {
        return sprintf('[%s]: S = %.2f, P = %.2f', static::class, $this->area(), $this->perimeter());
    }

    // Функция сравнения для usort: -1, 0 или 1
    public static function compareByArea(Figure $a, Figure $b): int
    {
        return $a->area() <=> $b->area();
    }
}

class Square extends Figure
{
    public function __construct(private float $side) {}

    public function area(): float
    {
        return $this->side ** 2;
    }

    public function perimeter(): float
    {
        return 4 * $this->side;
    }
}

class Triangle extends Figure
{
    public function __construct(private float $a, private float $b, private float $c)
    {
        if ($a <= 0 || $b <= 0 || $c <= 0 || $a + $b <= $c || $a + $c <= $b || $b + $c <= $a) {
            throw new InvalidArgumentException('Треугольник с такими сторонами не существует');
        }
    }

    // Формула Герона: S = sqrt(p(p-a)(p-b)(p-c)), p — полупериметр
    public function area(): float
    {
        $p = $this->perimeter() / 2;
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }

    public function perimeter(): float
    {
        return $this->a + $this->b + $this->c;
    }
}

class Circle extends Figure
{
    public function __construct(private float $radius) {}

    public function area(): float
    {
        return M_PI * $this->radius ** 2;
    }

    public function perimeter(): float
    {
        return 2 * M_PI * $this->radius; // длина окружности
    }
}

// ---- Демонстрация ----
$figures = [new Square(5), new Triangle(3, 4, 5), new Circle(2), new Square(3)];

echo "До сортировки:" . PHP_EOL;
foreach ($figures as $f) {
    echo '  ' . $f->info() . PHP_EOL;
}

usort($figures, Figure::compareByArea(...)); // по возрастанию площади

echo PHP_EOL . "После сортировки по площади:" . PHP_EOL;
foreach ($figures as $f) {
    echo '  ' . $f->info() . PHP_EOL;
}

echo PHP_EOL . 'compareByArea(Square(3), Circle(2)) = ' . Figure::compareByArea(new Square(3), new Circle(2)) . PHP_EOL;


try {
    $x = new Figure();
} catch (Error $e) {
    echo PHP_EOL . 'Ошибка: ' . $e->getMessage() . PHP_EOL;
}
