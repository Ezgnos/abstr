<?php
declare(strict_types=1);

// Задача 2.1. Система уведомлений (интерфейсы)

// Длина в символах (strlen считает байты, а кириллица в UTF-8 занимает по 2 байта)
function textLength(string $s): int
{
    return function_exists('mb_strlen') ? mb_strlen($s) : count(preg_split('//u', $s, -1, PREG_SPLIT_NO_EMPTY));
}

function textCut(string $s, int $n): string
{
    return function_exists('mb_substr')
        ? mb_substr($s, 0, $n)
        : implode('', array_slice(preg_split('//u', $s, -1, PREG_SPLIT_NO_EMPTY), 0, $n));
}

interface NotificationInterface
{
    public const MAX_LENGTH = 250;

    public function send(string $recipient, string $message): bool;
    public function getChannelName(): string;

    // Добавлено сверх задания: причина последней неудачи, чтобы сервис мог вывести её в отчёте
    public function getLastError(): string;
}

class EmailNotification implements NotificationInterface
{
    private string $lastError = '';

    public function send(string $recipient, string $message): bool
    {
        $this->lastError = '';
        if (!str_contains($recipient, '@')) {
            $this->lastError = 'получатель должен содержать «@»';
            return false;
        }
        $len = textLength($message);
        if ($len > self::MAX_LENGTH) {
            $this->lastError = "длина сообщения {$len} превышает " . self::MAX_LENGTH;
            return false;
        }
        return true;
    }

    public function getChannelName(): string
    {
        return 'Email';
    }

    public function getLastError(): string
    {
        return $this->lastError;
    }
}

class SmsNotification implements NotificationInterface
{
    private const SMS_LIMIT = 70;
    private string $lastError = '';

    public function send(string $recipient, string $message): bool
    {
        $this->lastError = '';
        if (!str_starts_with($recipient, '+')) {
            $this->lastError = 'получатель должен начинаться с «+»';
            return false;
        }
        $len = textLength($message);
        if ($len > self::SMS_LIMIT) {
            $this->lastError = "длина сообщения {$len} превышает " . self::SMS_LIMIT;
            return false;
        }
        return true;
    }

    public function getChannelName(): string
    {
        return 'SMS';
    }

    public function getLastError(): string
    {
        return $this->lastError;
    }
}

class PushNotification implements NotificationInterface
{
    private string $lastSent = '';

    public function send(string $recipient, string $message): bool
    {
        $this->lastSent = textCut($message, self::MAX_LENGTH); // обрезаем, но всегда успех
        return true;
    }

    public function getChannelName(): string
    {
        return 'Push';
    }

    public function getLastError(): string
    {
        return '';
    }

    public function getLastSent(): string
    {
        return $this->lastSent;
    }
}

class NotificationService
{
    /** @param NotificationInterface[] $channels */
    public function sendAll(array $channels, string $recipient, string $message): void
    {
        foreach ($channels as $channel) {
            $ok = $channel->send($recipient, $message);
            $result = $ok ? 'успешно' : 'ошибка: ' . $channel->getLastError();
            echo '  [' . $channel->getChannelName() . '] ' . $result . PHP_EOL;
        }
    }
}

// ---- Демонстрация ----
$push = new PushNotification();
$channels = [new EmailNotification(), new SmsNotification(), $push];
$service = new NotificationService();

$short = 'Ваш код: 1234';
$long = str_repeat('Длинное сообщение. ', 20); // 380 символов

echo "1) Короткое сообщение, получатель user@mail.com:" . PHP_EOL;
$service->sendAll($channels, 'user@mail.com', $short);

echo PHP_EOL . "2) Короткое сообщение, получатель +79001234567:" . PHP_EOL;
$service->sendAll($channels, '+79001234567', $short);

echo PHP_EOL . "3) Длинное сообщение (" . textLength($long) . " симв.), получатель user@mail.com:" . PHP_EOL;
$service->sendAll($channels, 'user@mail.com', $long);
echo '  Push доставил символов: ' . textLength($push->getLastSent()) . PHP_EOL;

echo PHP_EOL . "4) Длинное сообщение, получатель +79001234567:" . PHP_EOL;
$service->sendAll($channels, '+79001234567', $long);
