<?php

interface NotificationInterface
{
    public function send(string $message): void;
}

class EmailNotification implements NotificationInterface
{
    public function send(string $message): void
    {
        echo "Email sent: {$message}" . PHP_EOL;
    }
}

class SMSNotification implements NotificationInterface
{
    public function send(string $message): void
    {
        echo "SMS sent: {$message}" . PHP_EOL;
    }
}

class NotificationManager
{
    private NotificationInterface $notifier;

    public function __construct(NotificationInterface $notifier)
    {
        $this->notifier = $notifier; // وابستگی به اینترفیس بالا‌رده
    }

    public function notifyUser(string $message): void
    {
        $this->notifier->send($message);
    }
}

// استفاده
$emailNotifier = new EmailNotification();
$smsNotifier = new SMSNotification();

$manager = new NotificationManager($emailNotifier);
$manager->notifyUser("You have a new follower!");

$manager = new NotificationManager($smsNotifier);
$manager->notifyUser("You have a new message!");
