<?php

class EmailNotification
{
    public function send(string $message): void
    {
        echo "Email sent: {$message}" . PHP_EOL;
    }
}

class NotificationManager
{
    private EmailNotification $notifier;

    public function __construct()
    {
        // نقض DIP: NotificationManager به کلاس پایین‌رده EmailNotification وابسته است
        $this->notifier = new EmailNotification();
    }

    public function notifyUser(string $message): void
    {
        $this->notifier->send($message);
    }
}

// استفاده
$manager = new NotificationManager();
$manager->notifyUser("You have a new follower!");
