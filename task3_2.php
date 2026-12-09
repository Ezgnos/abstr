<?php
declare(strict_types=1);

// Задача 3.2. Конфликты и абстрактные методы трейтов

trait HtmlRenderTrait
{
    public function render(array $data): string
    {
        return implode(PHP_EOL, array_map(fn($item): string => '<p>' . $item . '</p>', $data));
    }

    public function getFormat(): string
    {
        return 'HTML';
    }
}

trait PlainRenderTrait
{
    public function render(array $data): string
    {
        return implode(PHP_EOL, $data);
    }

    public function getFormat(): string
    {
        return 'Plain text';
    }
}

trait IdentifiableTrait
{

    abstract public function getId(): int;

    public function getLabel(): string
    {
        return 'Объект #' . $this->getId();
    }
}


class Document
{
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;

        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;

        getLabel as private; // метод из трейта становится приватным
    }

    public function __construct(private int $id) {}

    // Реализация метода, которого требует IdentifiableTrait
    public function getId(): int
    {
        return $this->id;
    }

    public function printLabel(): void
    {
        echo $this->getLabel() . PHP_EOL; // внутри класса приватный метод доступен
    }
}

// ---- Демонстрация ----
$doc = new Document(7);
$data = ['Первый абзац', 'Второй абзац'];

echo "render():" . PHP_EOL . $doc->render($data) . PHP_EOL . PHP_EOL;
echo "renderPlain():" . PHP_EOL . $doc->renderPlain($data) . PHP_EOL . PHP_EOL;

echo 'getFormat():      ' . $doc->getFormat() . PHP_EOL;
echo 'getPlainFormat(): ' . $doc->getPlainFormat() . PHP_EOL;
echo 'getId():          ' . $doc->getId() . PHP_EOL;

echo 'printLabel():     ';
$doc->printLabel();

try {
    echo $doc->getLabel(); // снаружи метод приватный
} catch (Error $e) {
    echo PHP_EOL . 'Ошибка: ' . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . 'class_uses(Document): ' . implode(', ', class_uses($doc)) . PHP_EOL;
