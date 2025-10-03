<?php

interface TransactionProcessingInterface
{
    public function processTransaction(float $amount): void;
}

interface ReportingInterface
{
    public function generateReport(): void;
}

interface NotificationInterface
{
    public function sendNotification(string $message): void;
}

class TransactionManager implements TransactionProcessingInterface
{
    public function processTransaction(float $amount): void
    {
        echo "Transaction of {$amount} processed" . PHP_EOL;
    }
}

class ReportingService implements ReportingInterface
{
    public function generateReport(): void
    {
        echo "Financial report generated" . PHP_EOL;
    }
}

class NotificationService implements NotificationInterface
{
    public function sendNotification(string $message): void
    {
        echo "Notification sent: {$message}" . PHP_EOL;
    }
}

// استفاده
$txnManager = new TransactionManager();
$reportService = new ReportingService();
$notificationService = new NotificationService();

$txnManager->processTransaction(1000);
$reportService->generateReport();
$notificationService->sendNotification("Transaction processed");
