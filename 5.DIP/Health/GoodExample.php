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

class PatientNotifier
{
    private NotificationInterface $notifier;

    public function __construct(NotificationInterface $notifier)
    {
        $this->notifier = $notifier; // وابستگی به اینترفیس بالا‌رده
    }

    public function notifyPatient(string $message): void
    {
        $this->notifier->send($message);
    }
}

// استفاده
$emailNotifier = new EmailNotification();
$smsNotifier = new SMSNotification();

$notifier = new PatientNotifier($emailNotifier);
$notifier->notifyPatient("Your test results are ready.");

$notifier = new PatientNotifier($smsNotifier);
$notifier->notifyPatient("Your appointment is confirmed.");
