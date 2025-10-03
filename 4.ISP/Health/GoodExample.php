<?php

interface PatientManagementInterface
{
    public function addPatient(string $name): void;
}

interface NotificationInterface
{
    public function sendNotification(string $message): void;
}

interface BillingInterface
{
    public function generateInvoice(float $amount): void;
}

class PatientManager implements PatientManagementInterface
{
    public function addPatient(string $name): void
    {
        echo "Patient {$name} added" . PHP_EOL;
    }
}

class NotificationService implements NotificationInterface
{
    public function sendNotification(string $message): void
    {
        echo "Notification sent: {$message}" . PHP_EOL;
    }
}

class BillingService implements BillingInterface
{
    public function generateInvoice(float $amount): void
    {
        echo "Invoice generated: {$amount}" . PHP_EOL;
    }
}

// استفاده
$patientManager = new PatientManager();
$notifier = new NotificationService();
$billing = new BillingService();

$patientManager->addPatient("John Doe");
$notifier->sendNotification("Patient John Doe added");
$billing->generateInvoice(500);
