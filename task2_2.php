<?php
declare(strict_types=1);

// Задача 2.2. Валидаторы данных (интерфейсы)

function textLength(string $s): int
{
    return function_exists('mb_strlen') ? mb_strlen($s) : count(preg_split('//u', $s, -1, PREG_SPLIT_NO_EMPTY));
}

interface ValidatorInterface
{
    public function validate(mixed $value): bool;
    public function getErrorMessage(): string;
}

interface NamedInterface
{
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(private int $minLength) {}

    public function validate(mixed $value): bool
    {
        $this->error = '';
        if (!is_string($value)) {
            $this->error = 'значение должно быть строкой';
            return false;
        }
        $len = textLength($value);
        if ($len < $this->minLength) {
            $this->error = "минимум {$this->minLength} символов, получено {$len}";
            return false;
        }
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }

    public function getName(): string
    {
        return "MinLength({$this->minLength})";
    }
}

class RangeValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(private float $min, private float $max) {}

    public function validate(mixed $value): bool
    {
        $this->error = '';
        if (!is_numeric($value)) {
            $this->error = 'значение должно быть числом';
            return false;
        }
        $number = (float) $value;
        if ($number < $this->min || $number > $this->max) {
            $this->error = "число должно быть от {$this->min} до {$this->max}";
            return false;
        }
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }

    public function getName(): string
    {
        return "Range({$this->min}..{$this->max})";
    }
}

class EmailValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function validate(mixed $value): bool
    {
        $this->error = '';
        if (!is_string($value) || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->error = 'некорректный адрес электронной почты';
            return false;
        }
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }

    public function getName(): string
    {
        return 'Email';
    }
}


function runValidation(array $validators, mixed $value): bool
{
    $allOk = true;
    foreach ($validators as $v) {
        $ok = $v->validate($value);
        echo '  ' . $v->getName() . ': ' . ($ok ? 'OK' : 'ошибка — ' . $v->getErrorMessage()) . PHP_EOL;
        $allOk = $allOk && $ok;
    }
    return $allOk;
}

function check(string $title, array $validators, mixed $value): void
{
    echo $title . ' «' . (is_scalar($value) ? $value : gettype($value)) . '»:' . PHP_EOL;
    $result = runValidation($validators, $value);
    echo '  Итог: ' . ($result ? 'данные корректны' : 'данные НЕ прошли проверку') . PHP_EOL . PHP_EOL;
}

// ---- Демонстрация ----
$loginRules = [new MinLengthValidator(5)];
check('Логин', $loginRules, 'ivan');
check('Логин', $loginRules, 'ivan123');

$ageRules = [new RangeValidator(18, 99)];
check('Возраст', $ageRules, 17);
check('Возраст', $ageRules, 25);
check('Возраст', $ageRules, 'abc');

$emailRules = [new MinLengthValidator(6), new EmailValidator()]; // цепочка из двух
check('Почта', $emailRules, 'user@');
check('Почта', $emailRules, 'user@mail.com');
