<?php


interface FinanceService
{
    public function processTransaction(float $amount): void;

    public function generateReport(): void;

    public function sendNotification(string $message): void;
}

class TransactionManager implements FinanceService
{
    public function processTransaction(float $amount): void
    {
        echo "Transaction of {$amount} processed" . PHP_EOL;
    }

    // نقض ISP: کلاس مجبور است متدهایی که نیاز ندارد پیاده‌سازی کند
    public function generateReport(): void
    {
        throw new \Exception("Not responsible for reporting");
    }

    public function sendNotification(string $message): void
    {
        throw new \Exception("Not responsible for notifications");
    }
}
