<?php
declare(strict_types=1);

// Задача 3.1. Скидки через трейт

trait DiscountableTrait
{
    protected float $discountPercent = 0.0;

    // Класс обязан предоставить базовую цену
    abstract public function getBasePrice(): float;

    public function setDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 90) {
            throw new InvalidArgumentException("Скидка должна быть от 0 до 90%, получено: {$percent}");
        }
        $this->discountPercent = $percent;
    }

    public function getFinalPrice(): float
    {
        return $this->getBasePrice() * (1 - $this->discountPercent / 100);
    }

    public function getDiscountInfo(): string
    {
        return sprintf(
            'Скидка %s%%: %.2f руб. → %.2f руб.',
            $this->discountPercent,
            $this->getBasePrice(),
            $this->getFinalPrice()
        );
    }
}

class Course
{
    use DiscountableTrait;

    public function __construct(private float $price) {}

    public function getBasePrice(): float
    {
        return $this->price;
    }
}

class Subscription
{
    use DiscountableTrait;

    public function __construct(private float $monthlyPrice, private int $months) {}

    public function getBasePrice(): float
    {
        return $this->monthlyPrice * $this->months;
    }
}

// ---- Демонстрация ----
$course = new Course(1000);
$course->setDiscount(15);

$subscription = new Subscription(300, 12);
$subscription->setDiscount(25);

echo 'Курс:    ' . $course->getDiscountInfo() . PHP_EOL;
echo 'Подписка: ' . $subscription->getDiscountInfo() . PHP_EOL;

// Скидка по умолчанию 0
$plain = new Course(500);
echo 'Без скидки: ' . $plain->getDiscountInfo() . PHP_EOL;

// Недопустимая скидка
try {
    $course->setDiscount(95);
} catch (InvalidArgumentException $e) {
    echo PHP_EOL . 'Ошибка: ' . $e->getMessage() . PHP_EOL;
}
echo 'Скидка курса после неудачной попытки не изменилась: ' . $course->getDiscountInfo() . PHP_EOL;

// Какие трейты используют классы
echo PHP_EOL . 'class_uses(Course):       ' . implode(', ', class_uses($course)) . PHP_EOL;
echo 'class_uses(Subscription): ' . implode(', ', class_uses($subscription)) . PHP_EOL;
