<?php
trait Formatter{
    public static bool $uppercase = false;

    public function format(string $text): string
    {
        if (self::$uppercase) {
            $text = mb_strtoupper($text, 'UTF-8');
        }

        $dateTime = date('d.m.Y H:i:s');
        return "[{$dateTime}] {$text}";
    }
}

interface Notifiable{
    public function send(string $message);
    public function getChannel(): string;
}

abstract class Notification implements Notifiable{
    use Formatter;

    protected string $recipient;

    public function __construct(string $recipient)
    {
        $this->recipient = $recipient;
    }

    public function log(string $message)
    {
        $formatted = $this->format($message);
        $channel = $this->getChannel();
        echo "ЛОГ [{$channel} -> {$this->recipient}]: {$formatted}" . "\n";
    }

    abstract public function send(string $message);
}

class EmailNotification extends Notification
{
    public function getChannel(): string
    {
        return 'Email';
    }

    public function send(string $message)
    {
        echo "письмо отправлено на адрес {$this->recipient}: «{$message}»" . "\n";
    }
}

class SmsNotification extends Notification
{
    public function getChannel(): string
    {
        return 'SMS';
    }

    public function send(string $message): void
    {
        echo "SMS на номер {$this->recipient}: «{$message}»" . "\n";
    }
}

class PushNotification extends Notification
{
    public function getChannel(): string
    {
        return 'Push';
    }

    public function send(string $message)
    {
        echo "Push-уведомление на устройство пользователя {$this->recipient}: «{$message}»" . "\n";
    }
}

function notifyAll(array $channels, string $message)
{
    foreach ($channels as $ch) {
        if ($ch instanceof Notifiable) {
            $ch->send($message);
            if ($ch instanceof Notification) {
                $ch->log($message);
            }
            echo "\n";
        }
    }
}

$notifications = [
    new EmailNotification('student@university.ru'),
    new SmsNotification('+7 (999) 123-45-67'),
    new PushNotification('user_id_42'),
];

$text = 'завтра пары в дистанте';

echo "обычная рассылка: " . "\n";
notifyAll($notifications, $text);

echo "\n" . "рассылка в верхнем регистре (Formatter::\$uppercase = true)" . "\n";
Notification::$uppercase = true;
notifyAll($notifications, $text);
