<?php

class EmailNotification
{
    public function send(string $message): void
    {
        echo "Email sent: {$message}" . PHP_EOL;
    }
}

class PatientNotifier
{
    private EmailNotification $notifier;

    public function __construct()
    {
        // نقض DIP: PatientNotifier به کلاس پایین‌رده EmailNotification وابسته است
        $this->notifier = new EmailNotification();
    }

    public function notifyPatient(string $message): void
    {
        $this->notifier->send($message);
    }
}

// استفاده
$notifier = new PatientNotifier();
$notifier->notifyPatient("Your test results are ready.");

